<?php

class Task {
    public $id;
    public $content;

    function __construct($id , $content) {
        $this->id = $id;
        $this->content = $content;
    }

      function __destruct() {
        echo "The Task ID - {$this->id}. Content - {$this->content}. Has been deleted.";
    }

    function displayOne(){
        return "ID - " . $this->id . "\n" . "Content - " . $this->content . "\n";
    }


        function displayALL($tasks){
        echo "----- Uzdevumu saraksts -----\n";
        foreach($tasks as $task) {
         echo $task->display();
            }
        echo "------------------------------\n";
        }
    }

    
    // function Mytasks($tasks) {
    //     
    //     if (empty($tasks)) {
    //         echo "Nav neviena uzdevuma.\n";
    //     } else {
    //         foreach ($tasks as $index => $task) {
    //             echo 
    //         }
    //     }
    //     
    // }




$tasks = [
 $task1 = new Task (1 , "Pabeigt PHP kursu"),
 $task2 = new Task (2 , "Iegādāties produktus veikalā"),
 $task3 = new Task (3 , "Uzrakstīt atskaiti"),
];




$command = [ 
    "Izvadīt uzdevumu sarakstu",
    "Pievienot jaunu uzdevumu",
    "Dzēst eksistējošu uzdevumu"
];



function Updatetasks($u, $t){
    array_push($t, $u);
    echo "Uzdevums pievienots: $u\n";
    return $t;
}


function deleteTasks($u, $t){
    if (isset($t[$u - 1])) {
        echo " Uzdevums dzēsts: " . $t[$u - 1] . "\n";
        unset($t[$u - 1]);
        $t = array_values($t);
    } else {
        echo "⚠️ Nederīgs indekss!\n";
    }
    return $t;
}

while (true) {

    echo "\n===== KOMANDAS =====\n";
    foreach($command as $index => $c) {
        echo ($index+1) . ". $c\n";
    }
    echo "====================\n";

    $line = readline("Izvēlies komandu: ");
    readline_add_history($line);

    if ($line == "n") {
        echo " Cikls ir pārtraukts.\n";
        break;
    }

    switch ($line) {
        case "1":
            echo " Izvēlēta komanda: " . $command[0] . "\n";
            $task->displayALL($tasks);
            break;
        case "2":
            echo " Izvēlēta komanda: " . $command[1] . "\n";
            $update = readline(" Jauns uzdevums: ");
            $tasks = Updatetasks($update, $tasks);
            break;
        case "3":
            echo " Izvēlēta komanda: " . $command[2] . "\n";
            Mytasks($tasks);
            $delete = readline(" Dzēst (Indekss): ");
            $tasks = deleteTasks((int)$delete, $tasks); 
            break;
        default:
            echo "⚠️ Nepareiza komanda!\n";
    }
}

?>
