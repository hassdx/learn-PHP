<?php

class student{

    private string $name;
    private Int $grade;


    public function __construct($name,$grade){
        $this->name = $name;
        $this->grade = $grade;
    }

    public function getName(){
        return $this->name; 
    }

    public function getGrade(){

        return $this->grade;
    }       

    public function setGrade($grade){

        $this->grade = $grade;

    }

}