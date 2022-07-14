<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\University;
use App\Models\Status;
use App\Models\AwsMedia;
use Illuminate\Database\Eloquent\SoftDeletes;

class AgentCompany extends Model
{
    protected $guarded = ['id'];
    protected $appends = ['logo_url'];
    use SoftDeletes;
    protected $dates = ['deleted_at'];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }

    public function region()
    {
        return $this->belongsTo(Region::class, 'region_id');
    }

    public function contact_person_country()
    {
        return $this->belongsTo(Country::class, 'contact_number_country_id', 'id');
    }

    public function region_country()
    {
        return $this->belongsTo(RegionsCountry::class, 'country_id', 'country_id');
    }

    public function supervisor()
    {
        return $this->belongsTo(RegionalSupervisorSetting::class, 'supervisor_id', 'id');
    }

    public function account_manager()
    {
        return $this->belongsTo(AgentAccountManager::class, 'account_manager_id', 'id');
    }

    public function assigned_account_manager(){
        return $this->belongsTo(User::class, 'account_manager_id', 'id');
    }

    public function agent_universities()
    {
        return $this->belongsToMany(University::class, 'uni_agent_company', 'agent_company_id', 'uni_id');
    }

    public function uni_status()
    {
        return $this->belongsTo(Status::class, 'uni_status_id');
    }

    public function office ()
    {
        return $this->hasOne(AgentOffice::class);
    }

    public function uni_agent_company ()
    {
        return $this->hasOne(UniAgentCompany::class, 'agent_company_id');
    }

    public function profile ()
    {
        return $this->hasOne(AgentCompanyProfile::class);
    }

    public function email_invitaions ()
    {
        return $this->hasMany(AgentInvitation::class);
    }

    public function signup_invitaions_count ()
    {
        return $this->hasMany(AgentInvitation::class);
    }


    public function logo_media(){
        return $this->belongsTo(AwsMedia::class, 'logo_media_id');
    }

    public function getLogoUrlAttribute(){

        if($this->logo_media_id){
            return tmp_aws_media($this->logo_media);
        }else return no_img();

    }
        
    public function active_banks ()
    {
        return $this->hasMany(BankAccountInformation::class)
        ->where('active', 1)
        ->orderBy('is_primary', 'desc')
        ->orderBy('verified_at', 'desc');
    }
        
    public function banks ()
    {
        return $this->hasMany(BankAccountInformation::class)
        ->orderBy('is_primary', 'desc')
        ->orderBy('verified_at', 'desc')
        ->orderBy('active', 'desc');
        // ->orderBy('id', 'desc');
    }
        
    public function agent_student_list_invoices ()
    {
        $cl_status_confirmed = get_status('cl_status_confirmed');
        return $this->hasMany(AgentStudentList::class)->where('cl_status', $cl_status_confirmed->id);
    }
        
    public function territories ()
    {
        return $this->hasOne(AgentTerritory::class);
    }
        
    public function territory ()
    {
        return $this->belongsTo(Territory::class);
    }
        
    public function recruitment_markets ()
    {
        return $this->hasMany(RecruitmentMarket::class);
    }

}
