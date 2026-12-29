<?php

namespace App\Modules\Grading;

interface Grader
{
    /**
     * Grade a written answer against rubric criteria.
     * Must NOT receive student name or email.
     *
     * @param array{question:string,stimulus:?string,prompt:?string,key_points:?string,answer_text:string,criteria:array<int,array{id:int,description:string,max_score:int}>,image_urls:array<int,string>} $payload
     * @return array{criteria:array<int,array{id:int,score:int,evidence:string,missing:string,mistake_type:?string}>,good:string,improve:string}
     */
    public function grade(array $payload): array;
}
