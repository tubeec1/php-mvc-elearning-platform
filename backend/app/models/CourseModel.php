<?php

class CourseModel{
  private $conn;
  public function __construct($con)
  {
    $this->conn = $con;
  }

  public function getStudentCourses($student_id)
{
    $stmt = $this->conn->prepare("
        SELECT 
            courses.id,
            courses.title,
            courses.description,
            courses.thumbnail,
            courses.price,
            courses.created_at,

            categories.name AS category_name,
            users.full_name AS teacher_name

        FROM enrollments

        JOIN courses 
            ON enrollments.course_id = courses.id

        JOIN categories 
            ON courses.category_id = categories.id

        JOIN users 
            ON courses.teacher_id = users.id

        WHERE enrollments.student_id = ?

        ORDER BY courses.created_at DESC
    ");

    $stmt->execute([$student_id]);

    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return [
        "status" => true,
        "message" => "Student enrolled courses fetched successfully",
        "data" => $courses
    ];
}


  public function getCourses(){
    $stmt = $this->conn->prepare("SELECT 
      courses.id,
      courses.title,
      courses.description,
      courses.thumbnail,
      courses.price,
      courses.created_at,

      categories.name AS category_name,

      users.full_name AS teacher_name

      FROM courses

      JOIN categories 
          ON courses.category_id = categories.id

      JOIN users 
          ON courses.teacher_id = users.id

      ORDER BY courses.created_at DESC;
      "
    );
    $stmt->execute();
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return [
      "status"=>true,
      "message"=> "All courses are here",
      "data"=>$courses
    ];

  }

  public function popularCourses(){
    $stmt = $this->conn->prepare("SELECT 
      courses.id,
      courses.title,
      courses.description,
      courses.thumbnail,
      courses.price,

      categories.name AS category_name,
      users.full_name AS teacher_name,

      COUNT(enrollments.id) AS total_students

      FROM courses

      JOIN categories 
          ON courses.category_id = categories.id

      JOIN users 
          ON courses.teacher_id = users.id

      LEFT JOIN enrollments
          ON enrollments.course_id = courses.id

      GROUP BY courses.id

      ORDER BY total_students DESC

      LIMIT 3;
      "
    );
    $stmt->execute();
    $popularCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return [
      "status"=> true,
      "message"=>"This are popular courses",
      "data"=>$popularCourses
    ];
  }
}


?>