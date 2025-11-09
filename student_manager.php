<?php

require './student.php'; 
class Student_manager{

    private $students = [];


    public function add_student(string $name, int $grade){
        if($grade > 100 || $grade < 0){
            $grade = -1;
        }
        
        $this->students[$name] = new Student($name, $grade);
    }

    public function update_grade($name,  $grade){   
        if(isset($this->students[$name])){
            $this->students[$name]->setGrade($grade);
        }
        else{
            echo "<<<<< Student not found >>>>>>" . "\n";
        }
    }

    public function remove_student($name){
        
        if(isset($this->students[$name])){
           unset($this->students[$name]); 
        }
        else{
            echo"<<<<<<<<<<<<<<<<< student not found >>>>>>>>>>>>>>>>>" . "\n";
        }
        
    }
    
    public function display_student(){
        if(empty($this->students)){
            echo'No students found.';
        }
        else{

            echo"================"."\n";
            foreach( $this->students as $student ){

                echo"student: " . $student->getName() . "grade: ".$student->getGrade()  ."\n" ;
            }

            echo"================"."\n";

        }
       
    }

}