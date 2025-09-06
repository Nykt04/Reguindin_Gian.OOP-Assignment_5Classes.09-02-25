<?php

// Reguindin, Gian Karlo C.
// BSCS-2A
// Object Oriented Programming
// Assignment 09-02-25

// 5 classes: Student, WorkingStudent, Teacher, Course, and Department

class Student {
    private $name;
    private $age;
    private $studentId;

    public function setName($name): void {
        $this->name = $name;
    }
    public function getName(): string {
        return $this->name;
    }
    public function setAge($age): void {
        $this->age = $age;
    }
    public function getAge(): mixed {
        return $this->age;
    }
    public function setStudentId($studentId): void {
        $this->studentId = $studentId;
    }
    public function getStudentId(): mixed {
        return $this->studentId;
    }
}

class WorkingStudent extends Student {
    private $jobTitle;
    private $hoursPerWeek;

    public function setJobTitle($jobTitle): void {
        $this->jobTitle = $jobTitle;
    }
    public function getJobTitle(): string {
        return $this->jobTitle;
    }
    public function setHoursPerWeek($hours): void {
        $this->hoursPerWeek = $hours;
    }
    public function getHoursPerWeek(): mixed {
        return $this->hoursPerWeek;
    }
}

class Teacher {
    private $name;
    private $age;
    private $employeeId;

    public function setName($name): void {
        $this->name = $name;
    }
    public function getName(): string {
        return $this->name;
    }
    public function setAge($age): void {
        $this->age = $age;
    }
    public function getAge(): mixed {
        return $this->age;
    }
    public function setEmployeeId($employeeId): void {
        $this->employeeId = $employeeId;
    }
    public function getEmployeeId(): mixed {
        return $this->employeeId;
    }
}

class Course {
    private $id;
    private $name;
    private $credits;

    public function setId($id): void {
        $this->id = $id;
    }
    public function getId(): mixed {
        return $this->id;
    }
    public function setName($name): void {
        $this->name = $name;
    }
    public function getName(): string {
        return $this->name;
    }
    public function setCredits($credits): void {
        $this->credits = $credits;
    }
    public function getCredits(): mixed {
        return $this->credits;
    }
}

class Department {
    private $deptName;
    private $deptId;
    private $deptTeachers;
    private $deptCourses;

    public function setDeptName($deptName): void {
        $this->deptName = $deptName;
    }
    public function getDeptName(): string {
        return $this->deptName;
    }
    public function setDeptId($deptId): void {
        $this->deptId = $deptId;
    }
    public function getDeptId(): mixed {
        return $this->deptId;
    }
    public function setDeptTeachers($deptTeachers): void {
        $this->deptTeachers = $deptTeachers;
    }
    public function getDeptTeachers(): mixed {
        return $this->deptTeachers;
    }
    public function setDeptCourses($deptCourses): void {
        $this->deptCourses = $deptCourses;
    }
    public function getDeptCourses(): mixed {
        return $this->deptCourses;
    }
}


$student = new Student();
$student->setName(name: "Gian Reguindin");
$student->setAge(age: 19);
$student->setStudentId(studentId: "202410740");

// Testing: Private properties
// Pa un-comment nalang po sir para matest po ung sa private properties.
// echo $student->name; // Error: Cannot access private property
// echo $student->age; // Error: Cannot access private property
// echo $student->studentId; // Error: Cannot access private property

echo "Student Details:<br>";
echo "Name: " . $student->getName() . "<br>";
echo "Age: " . $student->getAge() . "<br>";
echo "Student ID: " . $student->getStudentId() . "<br><br>";

$workingStudent = new WorkingStudent();
$workingStudent->setName(name: "Renz Sabeniano");
$workingStudent->setAge(age: 20);
$workingStudent->setStudentId(studentId: "202410741");
$workingStudent->setJobTitle(jobTitle: "McDonald's Crew");
$workingStudent->setHoursPerWeek(hours: 30);

echo "Working Student Details:<br>";
echo "Name: " . $workingStudent->getName() . "<br>";
echo "Age: " . $workingStudent->getAge() . "<br>";
echo "Student ID: " . $workingStudent->getStudentId() . "<br>";
echo "Job Title: " . $workingStudent->getJobTitle() . "<br>";
echo "Hours per Week: " . $workingStudent->getHoursPerWeek() . "<br><br>";

$teacher = new Teacher();
$teacher->setName(name: "Mr. Loudel Manaloto");
$teacher->setAge(age: 28);
$teacher->setEmployeeId(employeeId: "GN-0000T");

echo "Teacher Details:<br>";
echo "Name: " . $teacher->getName() . "<br>";
echo "Age: " . $teacher->getAge() . "<br>";
echo "Employee ID: " . $teacher->getEmployeeId() . "<br><br>";

$course = new Course();
$course->setId(id: "CS101");
$course->setName(name: "Introduction to Computer Science");
$course->setCredits(credits: 3);

echo "Course Details:<br>";
echo "ID: " . $course->getId() . "<br>";
echo "Name: " . $course->getName() . "<br>";
echo "Credits: " . $course->getCredits() . "<br>";

$department = new Department();
$department->setDeptName(deptName: "College of Computer Studies");
$department->setDeptId(deptId: "CCS-001");
$department->setDeptTeachers(deptTeachers: ["Mr. Loudel Manaloto", "Ms. Armilyn Martinez"]);
$department->setDeptCourses(deptCourses: ["CS101", "CS102"]);

echo "Department Details:<br><br>";
echo "Department Name: " . $department->getDeptName() . "<br>";
echo "Department ID: " . $department->getDeptId() . "<br>";
echo "Department Teachers: " . implode(separator: ", ", array: $department->getDeptTeachers()) . "<br>";
echo "Department Courses: " . implode(separator: ", ", array: $department->getDeptCourses()) . "<br>";

?>