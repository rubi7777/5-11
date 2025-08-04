<?php
// 学生クラス
class Student {
    private $name;
    private $studentId;

    public function __construct($name, $studentId) {
        $this->name = $name;
        $this->studentId = $studentId;
    }

    public function getName() {
        return $this->name;
    }

    public function getStudentId() {
        return $this->studentId;
    }
}

// コースクラス
class Course {
    private $name;
    private $students = [];

    public function __construct($name) {
        $this->name = $name;
    }

    public function addStudent($student) {
        $this->students[] = $student;
    }

    public function getStudents() {
        return $this->students;
    }

    public function getName() {
        return $this->name;
    }
}

// 成績クラス
class Grade {
    private $student;
    private $course;
    private $grade;

    public function __construct($student, $course, $grade) {
        $this->student = $student;
        $this->course = $course;
        $this->grade = $grade;
    }

    public function getGrade() {
        return [
            '学生名' => $this->student->getName(),
            '学籍番号' => $this->student->getStudentId(),
            'コース名' => $this->course->getName(),
            '成績' => $this->grade
        ];
    }
}

// ==== 動作テスト ====

// 学生を作成
$student1 = new Student("佐藤花子", "S12345");
$student2 = new Student("鈴木太郎", "S67890");

// コースを作成し学生を追加
$courseMath = new Course("数学");
$courseMath->addStudent($student1);
$courseMath->addStudent($student2);

// 成績を登録
$grade1 = new Grade($student1, $courseMath, 85);
$grade2 = new Grade($student2, $courseMath, 92);

// 成績表示
print_r($grade1->getGrade());
print_r($grade2->getGrade());
