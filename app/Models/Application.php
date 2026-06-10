<?php

namespace App\Models;

use App\Traits\AutoFill;
use App\Traits\HashId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Jenssegers\Mongodb\Eloquent\Model;

class Application extends Model
{
    use HasFactory, HashId, AutoFill;

    public function user(){
        return $this->belongsTo('App\Models\User');
    }

    public function cohort(){
        return $this->belongsTo('App\Models\Cohort');
    }

    public function comments(){
        return $this->hasMany('App\Models\ExpertComment');
    }

    public function milestones(){
        return $this->hasMany('App\Models\Milestone');
    }

    public function getEvaluationScoresAttribute(){
        return $this->evaluation ? array_filter($this->evaluation, function($item, $key){
            return !in_array($key, ['remarks', 'sector']);
        }, ARRAY_FILTER_USE_BOTH) : [];
    }

    public function getScoresAttribute(){
        return $this->evaluation_scores ? array_map(function($item){
            return array_sum($item);
        }, $this->evaluation_scores) : 0;
    }

    public function getScoreCountAttribute(){
        return $this->evaluation_scores ? array_map(function($item){
            return count($item);
        }, $this->evaluation_scores) : 0;
    }

    public function getScoreAttribute(){
        $score = $this->scores ? array_sum($this->scores) : 0;
        $total = $this->score_count ? array_sum($this->score_count) : 1;

        return round(($score / ($total * 5))*100, 2);
    }

    
}
