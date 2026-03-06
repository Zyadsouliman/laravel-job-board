<?php

namespace App\Models;


class Job
{
    public static function all(){
        return[
            ["jobtitle" => "software", "salary" => "2000"],
            ["jobtitle" => "backend", "salary" => "3000"],
            ["jobtitle" => "frontend", "salary" => "4000"],
        ];
    }
}
