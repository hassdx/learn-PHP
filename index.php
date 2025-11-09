<?php

require './student_manager.php';


$student_manager = new Student_manager();

echo'Welcome to student manager!' ."\n";

while(true){
    echo"1. Add student" . "\n";
    echo"2. remove student" . "\n";
    echo"3. update student" . "\n";
    echo"4. dispaly student" . "\n";
    echo"5. Exit " . "\n";
    echo" Choose an option" . "\n";

    $choice = fgets(STDIN);


    switch($choice){    

        case 1:
            echo "Enter student name to add: ";
            $name = fgets(STDIN);
            echo "Enter student grade to add: ";
            $grade = fgets(STDIN);
            $student_manager->add_student($name, $grade);
            break;
        
        case 2:
            echo "Enter student name to delete: ";
            $name = fgets(STDIN);
            $student_manager->remove_student($name);
            break;
        
        case 3:
            echo "Enter student name to upgrade: ";
            $name = fgets(STDIN);
            echo "Enter student grade to upgrade: ";
            $grade = fgets(STDIN);
            $student_manager->update_grade($name, $grade);
            break;
        
        case 4:
            $student_manager->display_student();
            break;

        case 5:
            echo "Exiting....";
            return;
        }
        


}
