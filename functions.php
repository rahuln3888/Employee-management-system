<?php
require_once __DIR__ . '/../config/db.php';

/** Total number of employees */
function getTotalEmployees(PDO $pdo): int {
    return (int) $pdo->query("SELECT COUNT(*) FROM employees")->fetchColumn();
}

/** Employees added this month */
function getNewEmployeesThisMonth(PDO $pdo): int {
    $stmt = $pdo->query("SELECT COUNT(*) FROM employees
                          WHERE MONTH(hire_date) = MONTH(CURDATE())
                          AND YEAR(hire_date) = YEAR(CURDATE())");
    return (int) $stmt->fetchColumn();
}

/** Total departments */
function getTotalDepartments(PDO $pdo): int {
    return (int) $pdo->query("SELECT COUNT(*) FROM departments")->fetchColumn();
}

/** Employees present today */
function getPresentToday(PDO $pdo): int {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM attendance WHERE attendance_date = CURDATE() AND status = 'Present'");
    $stmt->execute();
    return (int) $stmt->fetchColumn();
}

/** Employees on leave today */
function getOnLeaveToday(PDO $pdo): int {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM attendance WHERE attendance_date = CURDATE() AND status = 'Leave'");
    $stmt->execute();
    return (int) $stmt->fetchColumn();
}

/** Monthly employee growth for the current year (Jan..current month) */
function getEmployeeOverview(PDO $pdo): array {
    $months = [];
    $counts = [];
    $currentMonth = (int) date('n');

    for ($m = 1; $m <= $currentMonth; $m++) {
        $months[] = date('M', mktime(0, 0, 0, $m, 1));

        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM employees
             WHERE hire_date <= LAST_DAY(MAKEDATE(YEAR(CURDATE()), 1) + INTERVAL (:m - 1) MONTH)"
        );
        $stmt->execute(['m' => $m]);
        $counts[] = (int) $stmt->fetchColumn();
    }

    return ['labels' => $months, 'data' => $counts];
}

/** Employee distribution by department (as percentages) */
function getEmployeesByDepartment(PDO $pdo): array {
    $stmt = $pdo->query(
        "SELECT d.name, d.color, COUNT(e.id) AS total
         FROM departments d
         LEFT JOIN employees e ON e.department_id = d.id
         GROUP BY d.id
         ORDER BY total DESC"
    );
    $rows = $stmt->fetchAll();
    $grandTotal = array_sum(array_column($rows, 'total'));

    $result = [];
    foreach ($rows as $row) {
        $result[] = [
            'name'    => $row['name'],
            'color'   => $row['color'],
            'total'   => (int) $row['total'],
            'percent' => $grandTotal > 0 ? round(($row['total'] / $grandTotal) * 100) : 0,
        ];
    }
    return $result;
}

/** Most recently added employees */
function getRecentEmployees(PDO $pdo, int $limit = 5): array {
    $stmt = $pdo->prepare(
        "SELECT e.emp_code, e.name, e.email, e.phone, e.status, e.photo,
                d.name AS department, ds.title AS designation
         FROM employees e
         LEFT JOIN departments d ON e.department_id = d.id
         LEFT JOIN designations ds ON e.designation_id = ds.id
         ORDER BY e.created_at DESC
         LIMIT :limit"
    );
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

/* ---------------------------------------------------------------------
 * Employees CRUD (list / search / add / edit / delete)
 * ------------------------------------------------------------------- */

/** All departments, id + name only (for dropdowns) */
function getAllDepartmentsList(PDO $pdo): array {
    return $pdo->query("SELECT id, name FROM departments ORDER BY name")->fetchAll();
}

/** All designations, optionally filtered by department */
function getAllDesignationsList(PDO $pdo, ?int $departmentId = null): array {
    if ($departmentId) {
        $stmt = $pdo->prepare("SELECT id, title, department_id FROM designations WHERE department_id = :d ORDER BY title");
        $stmt->execute(['d' => $departmentId]);
        return $stmt->fetchAll();
    }
    return $pdo->query("SELECT id, title, department_id FROM designations ORDER BY title")->fetchAll();
}

/** Employees list with optional search + department filter */
function getEmployeesList(PDO $pdo, string $search = '', ?int $departmentId = null): array {
    $sql = "SELECT e.id, e.emp_code, e.name, e.email, e.phone, e.status,
                   d.name AS department, ds.title AS designation
            FROM employees e
            LEFT JOIN departments d ON e.department_id = d.id
            LEFT JOIN designations ds ON e.designation_id = ds.id
            WHERE 1=1";
    $params = [];

    if ($search !== '') {
        $sql .= " AND (e.name LIKE :search OR e.emp_code LIKE :search OR e.email LIKE :search)";
        $params['search'] = "%$search%";
    }
    if ($departmentId) {
        $sql .= " AND e.department_id = :dept";
        $params['dept'] = $departmentId;
    }
    $sql .= " ORDER BY e.created_at DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/** Single employee by id (for the edit form) */
function getEmployeeById(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare("SELECT * FROM employees WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/** Generate the next employee code, e.g. EMP001, EMP002... */
function generateNextEmpCode(PDO $pdo): string {
    $stmt = $pdo->query("SELECT emp_code FROM employees ORDER BY id DESC LIMIT 1");
    $last = $stmt->fetchColumn();
    $nextNum = 1;
    if ($last && preg_match('/(\d+)$/', $last, $m)) {
        $nextNum = (int) $m[1] + 1;
    }
    return 'EMP' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
}

/** Insert a new employee, returns the new id */
function createEmployee(PDO $pdo, array $data): int {
    $stmt = $pdo->prepare(
        "INSERT INTO employees (emp_code, name, department_id, designation_id, email, phone, status, hire_date)
         VALUES (:emp_code, :name, :department_id, :designation_id, :email, :phone, :status, :hire_date)"
    );
    $stmt->execute([
        'emp_code'       => $data['emp_code'],
        'name'           => $data['name'],
        'department_id'  => $data['department_id'] ?: null,
        'designation_id' => $data['designation_id'] ?: null,
        'email'          => $data['email'],
        'phone'          => $data['phone'],
        'status'         => $data['status'],
        'hire_date'      => $data['hire_date'] ?: null,
    ]);
    return (int) $pdo->lastInsertId();
}

/** Update an existing employee */
function updateEmployee(PDO $pdo, int $id, array $data): void {
    $stmt = $pdo->prepare(
        "UPDATE employees SET
            name = :name,
            department_id = :department_id,
            designation_id = :designation_id,
            email = :email,
            phone = :phone,
            status = :status,
            hire_date = :hire_date
         WHERE id = :id"
    );
    $stmt->execute([
        'name'           => $data['name'],
        'department_id'  => $data['department_id'] ?: null,
        'designation_id' => $data['designation_id'] ?: null,
        'email'          => $data['email'],
        'phone'          => $data['phone'],
        'status'         => $data['status'],
        'hire_date'      => $data['hire_date'] ?: null,
        'id'             => $id,
    ]);
}

/** Delete an employee */
function deleteEmployee(PDO $pdo, int $id): void {
    $stmt = $pdo->prepare("DELETE FROM employees WHERE id = :id");
    $stmt->execute(['id' => $id]);
}

/** Does another employee already use this email? (for validation) */
function emailExists(PDO $pdo, string $email, ?int $excludeId = null): bool {
    if ($excludeId) {
        $stmt = $pdo->prepare("SELECT id FROM employees WHERE email = :email AND id != :id");
        $stmt->execute(['email' => $email, 'id' => $excludeId]);
    } else {
        $stmt = $pdo->prepare("SELECT id FROM employees WHERE email = :email");
        $stmt->execute(['email' => $email]);
    }
    return (bool) $stmt->fetch();
}

/* ---------------------------------------------------------------------
 * Departments CRUD
 * ------------------------------------------------------------------- */

/** All departments with their employee count and color */
function getDepartmentsWithStats(PDO $pdo): array {
    return $pdo->query(
        "SELECT d.id, d.name, d.color, COUNT(e.id) AS employee_count
         FROM departments d
         LEFT JOIN employees e ON e.department_id = d.id
         GROUP BY d.id
         ORDER BY d.name"
    )->fetchAll();
}

/** Single department by id (for the edit form) */
function getDepartmentById(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare("SELECT * FROM departments WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/** Insert a new department, returns the new id */
function createDepartment(PDO $pdo, string $name, string $color): int {
    $stmt = $pdo->prepare("INSERT INTO departments (name, color) VALUES (:name, :color)");
    $stmt->execute(['name' => $name, 'color' => $color]);
    return (int) $pdo->lastInsertId();
}

/** Update an existing department */
function updateDepartment(PDO $pdo, int $id, string $name, string $color): void {
    $stmt = $pdo->prepare("UPDATE departments SET name = :name, color = :color WHERE id = :id");
    $stmt->execute(['name' => $name, 'color' => $color, 'id' => $id]);
}

/** Delete a department (only if it has no employees or designations attached) */
function deleteDepartment(PDO $pdo, int $id): bool {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM employees WHERE department_id = :id");
    $stmt->execute(['id' => $id]);
    if ((int) $stmt->fetchColumn() > 0) {
        return false; // still has employees, refuse to delete
    }
    $pdo->prepare("DELETE FROM designations WHERE department_id = :id")->execute(['id' => $id]);
    $pdo->prepare("DELETE FROM departments WHERE id = :id")->execute(['id' => $id]);
    return true;
}

/** Does another department already use this name? */
function departmentNameExists(PDO $pdo, string $name, ?int $excludeId = null): bool {
    if ($excludeId) {
        $stmt = $pdo->prepare("SELECT id FROM departments WHERE name = :name AND id != :id");
        $stmt->execute(['name' => $name, 'id' => $excludeId]);
    } else {
        $stmt = $pdo->prepare("SELECT id FROM departments WHERE name = :name");
        $stmt->execute(['name' => $name]);
    }
    return (bool) $stmt->fetch();
}

/* ---------------------------------------------------------------------
 * Designations CRUD
 * ------------------------------------------------------------------- */

/** All designations with department name + employee count */
function getDesignationsWithStats(PDO $pdo): array {
    return $pdo->query(
        "SELECT ds.id, ds.title, ds.department_id, d.name AS department_name,
                COUNT(e.id) AS employee_count
         FROM designations ds
         LEFT JOIN departments d ON d.id = ds.department_id
         LEFT JOIN employees e ON e.designation_id = ds.id
         GROUP BY ds.id
         ORDER BY ds.title"
    )->fetchAll();
}

/** Single designation by id (for the edit form) */
function getDesignationById(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare("SELECT * FROM designations WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/** Insert a new designation, returns the new id */
function createDesignation(PDO $pdo, string $title, ?int $departmentId): int {
    $stmt = $pdo->prepare("INSERT INTO designations (title, department_id) VALUES (:title, :department_id)");
    $stmt->execute(['title' => $title, 'department_id' => $departmentId ?: null]);
    return (int) $pdo->lastInsertId();
}

/** Update an existing designation */
function updateDesignation(PDO $pdo, int $id, string $title, ?int $departmentId): void {
    $stmt = $pdo->prepare("UPDATE designations SET title = :title, department_id = :department_id WHERE id = :id");
    $stmt->execute(['title' => $title, 'department_id' => $departmentId ?: null, 'id' => $id]);
}

/** Delete a designation (only if no employees currently hold it) */
function deleteDesignation(PDO $pdo, int $id): bool {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM employees WHERE designation_id = :id");
    $stmt->execute(['id' => $id]);
    if ((int) $stmt->fetchColumn() > 0) {
        return false; // still assigned to employees, refuse to delete
    }
    $pdo->prepare("DELETE FROM designations WHERE id = :id")->execute(['id' => $id]);
    return true;
}

/** Does another designation already use this title (within the same department)? */
function designationNameExists(PDO $pdo, string $title, ?int $departmentId, ?int $excludeId = null): bool {
    $sql = "SELECT id FROM designations WHERE title = :title AND department_id " . ($departmentId ? "= :dept" : "IS NULL");
    if ($excludeId) {
        $sql .= " AND id != :id";
    }
    $stmt = $pdo->prepare($sql);
    $params = ['title' => $title];
    if ($departmentId) {
        $params['dept'] = $departmentId;
    }
    if ($excludeId) {
        $params['id'] = $excludeId;
    }
    $stmt->execute($params);
    return (bool) $stmt->fetch();
}

/* ---------------------------------------------------------------------
 * Attendance (barcode scan)
 * ------------------------------------------------------------------- */

/** Find an active employee by their emp_code (the value encoded in the barcode) */
function getEmployeeByCode(PDO $pdo, string $empCode): ?array {
    $stmt = $pdo->prepare("SELECT * FROM employees WHERE emp_code = :code LIMIT 1");
    $stmt->execute(['code' => $empCode]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/** Insert or update today's attendance row for an employee (barcode scan or manual) */
function markAttendance(PDO $pdo, int $employeeId, string $status = 'Present'): void {
    $today = date('Y-m-d');
    $stmt = $pdo->prepare(
        "INSERT INTO attendance (employee_id, attendance_date, status, marked_at)
         VALUES (:eid, :date, :status, NOW())
         ON DUPLICATE KEY UPDATE status = :status2, marked_at = NOW()"
    );
    $stmt->execute([
        'eid'    => $employeeId,
        'date'   => $today,
        'status' => $status,
        'status2'=> $status,
    ]);
}

/** All active employees + today's attendance status (NULL if not yet marked) */
function getTodayAttendanceList(PDO $pdo): array {
    $today = date('Y-m-d');
    $stmt = $pdo->prepare(
        "SELECT e.id, e.emp_code, e.name, e.photo, d.name AS department_name,
                a.status, a.marked_at
         FROM employees e
         LEFT JOIN departments d ON d.id = e.department_id
         LEFT JOIN attendance a ON a.employee_id = e.id AND a.attendance_date = :date
         WHERE e.status = 'Active'
         ORDER BY e.name"
    );
    $stmt->execute(['date' => $today]);
    return $stmt->fetchAll();
}

/** Present / Absent / Leave / Not-marked counts for today */
function getTodayAttendanceStats(PDO $pdo): array {
    $rows = getTodayAttendanceList($pdo);
    $stats = ['Present' => 0, 'Absent' => 0, 'Leave' => 0, 'Not Marked' => 0];
    foreach ($rows as $r) {
        $stats[$r['status'] ?? 'Not Marked']++;
    }
    return $stats;
}