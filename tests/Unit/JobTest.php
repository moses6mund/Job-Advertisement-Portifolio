<?php

use App\Models\Job;
use App\Models\Employer;

it('belong to an employer', function () {
    //AAA

    //Arrange
    $employer = Employer::factory()->create();
    $job = Job::factory()->create([
        'employer_id' => $employer->id,
    ]);
    //Act and Assert 
    expect($job->employer->is($employer))->toBeTrue();
});

it('can have a tag',function(){
    $job = Job::factory()->create();

    $job->tag('Frontnd');

    expect($job->tags)->toHaveCount(1);
}); 
