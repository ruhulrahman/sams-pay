<?php

namespace App\Mail\Uclan;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

use App\Models\Territory;
use App\Models\Country;

class TerritoryAssignmentNotification extends Mailable{

    use Queueable, SerializesModels;

    public $uni, $tt, $ttm, $new_tt, $tt_countries;

    //$tt=territory, $ttm=territory manager, $new_tt= is new territorry

    public function __construct(Territory $tt, Bool $new_tt=TRUE){

        $this->tt=$tt;
        $this->uni=$tt->university;
        $this->ttm=$tt->manager;

        $this->tt_countries=Country::whereIn(
            'id', $tt->maps()->pluck('country_id')
        )->get();

        $this->new_tt=$new_tt;

    }

    public function build(){

        return $this->view('emails.uclan.territory_assignment_notification');

    }

}
