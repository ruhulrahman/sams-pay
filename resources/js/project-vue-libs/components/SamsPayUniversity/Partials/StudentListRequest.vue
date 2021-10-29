<template>
  <section class="root">
    <sidebar-form
      :show_sidebar="flag.show_list_requests"
      v-on:toggle-sidebar="toggle_list_request_form()"
    >
      <div class="list-requests-section" v-if="!flag.show_list_req_details">
        <div class="mb-1">
          <h5>
            <span class="align-middle">List Request</span>
            <span class="badge badge-primary hand ml-50" v-on:click="form.list_request.show_form=true">Add New</span>
          </h5>
        </div>

        <div class="row" v-show="!form.list_request.show_form">
          <div class="col">
            <div class="table-responsive" v-if="list.student_list_requests.length">
              <table class="table table-sm table-bordered">
                <thead>
                  <tr>
                    <th class="bg-light-primary">List Ref</th>
                    <th class="bg-light-primary">Created By</th>
                    <th class="text-center bg-light-primary">Status</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody v-for="row in list.student_list_requests" :key="row.id">
                  <tr>
                    <td>
                      <small v-html="cn(row, 'agent_student_list.list_code', '-')"></small>
                    </td>
                    <td>
                      <small>
                      <strong class="d-block" v-html="limit_str(cn(row, 'added_by.name', 'N/A'), 12)" :title="cn(row, 'added_by.name', 'N/A')"></strong>
                      </small>
                      <small v-html="row.created_at"></small>
                    </td>
                    <td class="text-center">
                      <span v-show="row.status=='Open'" class="badge badge-light-success badge-pill hand" v-on:click="toggle_change_list_status(row)">Open</span>
                      <span v-show="row.status=='Closed'" class="badge badge-light-danger badge-pill hand" v-on:click="toggle_change_list_status(row)">Closed</span>
                    </td>
                    <td class="text-center">
                      <i class="fa fa-search text-muted hand" v-on:click="show_list_req_details(row)"></i>
                    </td>
                  </tr>
                  <tr v-show="row.change_status">
                    <td colspan="4">
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" :name="'student_list_status_'+row.id" :id="'open_'+row.id" value="Open" v-model="form.list_req_status.status">
                        <label class="form-check-label" :for="'open_'+row.id">
                          Open
                        </label>
                      </div>
                      <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" :name="'student_list_status_'+row.id" :id="'closed_'+row.id" value="Closed" v-model="form.list_req_status.status">
                        <label class="form-check-label" :for="'closed_'+row.id">
                          Closed
                        </label>
                      </div>
                      <span class="badge badge-primary hand float-right" v-on:click="update_list_req_status()">
                        Update
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div v-else class="alert alert-warning text-center p-50" role="alert">
              <i class="fa fa-exclamation-triangle" aria-hidden="true"></i>
              Found no List Request.
            </div>
          </div>
        </div>

        <div class="list-request-form-section" v-show="form.list_request.show_form">
          <div class="row">
            <div class="col form-group">
              <textarea
                class="form-control"
                rows="2"
                placeholder="Enter your message"
                v-model="form.list_request.message"
              ></textarea>
            </div>
          </div>

          <div class="row">
            <div class="col form-group">
              <button
                class="
                  btn btn-primary btn-sm
                  waves-effect waves-float waves-light
                "
                v-on:click="save_list_request()"
              >
                Save
              </button>
              <button
                class="
                  btn btn-light btn-sm
                  waves-effect waves-float waves-light ml-50
                "
                v-on:click="close_new_request_form()"
              >
                Cancel
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="list-req-details" v-else>
        <div class="mb-1">
          <h5>
            <span class="align-middle">Request Details</span>
            <span class="badge badge-light-primary hand ml-50" v-on:click="close_list_req_details()">Go Back</span>
          </h5>
        </div>

        <div class="card">
          <div class="card-header p-1">
            <strong v-html="info.active_list_req.message"></strong>
          </div>
          <div class="card-body p-50 bg-light-info" style="border-radius: 0px 0px 5px 5px;">
            <span v-show="info.active_list_req.status=='Open'" class="badge badge-success badge-pill">Open</span>
            <span v-show="info.active_list_req.status=='Closed'" class="badge badge-danger badge-pill">Closed</span>

            <small>
            <i class="fa fa-user-o mx-25"></i>
            <span v-html="cn(info.active_list_req, 'added_by.name', 'N/A')"></span>
            <i class="fa fa-clock-o mx-25" aria-hidden="true"></i>
            <span v-html="cn(info.active_list_req, 'created_at', 'N/A')"></span>
            </small>

          </div>
        </div>

        <div class="row" v-show="info.active_list_req.status=='Open'">
          <div class="col text-right mt-50">
            <span class="badge badge-light-primary hand" v-on:click="toggle_comment_form()">Add Comment</span>
          </div>
        </div>

        <div class="list-req-comment-form" v-show="form.list_req_comment.show_form">
          <div class="row mt-50">
            <div class="col form-group">
              <textarea class="form-control" rows="2" v-model="form.list_req_comment.comment" placeholder="Comment here..."></textarea>
            </div>
          </div>
          <div class="row">
            <div class="col form-group">
              <button class="btn btn-primary btn-sm waves-effect waves-float waves-light" v-on:click="save_list_req_comment()">
                Save
              </button>
              <button class="btn btn-light btn-sm waves-effect waves-float waves-light ml-50"
                v-on:click="toggle_comment_form(false)"
              >
                Cancel
              </button>
            </div>
          </div>
        </div>

        <div class="req-comments-section">

          <div class="comment-block" v-for="row in list.list_req_comments" :key="row.id">
            <div class="d-flex justify-content-left align-items-center">
              <div class="avatar-wrapper">
                <div class="avatar  bg-light-primary  mr-1">
                  <span class="avatar-content" v-html="avatarText(row.added_by.name)"></span>
                </div>
              </div>
              <div class="d-flex flex-column">
                  <small class="font-weight-bold" v-html="row.comment"></small>
                  <small class="emp_post text-muted">
                    <i class="fa fa-calendar-plus-o mx-25" aria-hidden="true"></i>
                    <span v-html="row.created_at_date"></span>
                    <i class="fa fa-clock-o mx-25" aria-hidden="true"></i>
                    <span v-html="row.created_at"></span>
                  </small>
              </div>
            </div>
          </div>

        </div>

      </div>

    </sidebar-form>
  </section>
</template>

<script>
import SidebarForm from "../../SidebarForm";

export default {
  name: "StudentListRequest",
  props: ['list_id'],
  components: {
    SidebarForm,
    //BTabs, BTab,
    //HomeIcon, UserIcon,
  },
  data: () => {
    return {
      list: {
        student_list_requests:[],
        list_req_comments:[],
        list_req_statuses:{
          'Open':'Open',
          'Closed': 'Closed'
        }
      },
      form: {
        list_request:{
            show_form: false,
            student_id:'',
            message:'',
            list_id:''
        },
        list_req_comment:{
          show_form: false,
          list_request_id:'',
          comment:''
        },
        list_req_status:{
          id:'',
          status:''
        }
      },
      flag: {
        show_list_requests: false,
        show_list_req_details: false
      },
      info:{
        active_list_req:{}
      }
    };
  },
  created: function () {
    var ref = this;
    ref.setup_urls();
  },
  methods: {
    toggle_list_request_form: function () {
      var ref = this;
      var form = ref.form.list_request;
      ref.flag.show_list_requests = !ref.flag.show_list_requests;

      if (!ref.flag.show_list_requests) {
        form.message = "";
        form.list_id = "";
        form.student_id = "";
        form.tab_index = 0;
      } else {
        ref.close_new_request_form();
        ref.close_list_req_details();
        ref.get_student_list_requests();
      }
    },
    open_list_request_form: function(agent_student_list){

        var ref=this;
        var form=ref.form.list_request;
        form.list_id=agent_student_list.id;
        this.toggle_list_request_form();

    },
    open_list_req_with_student: function(agent_student){

        var ref=this;
        var form=ref.form.list_request;
        form.list_id=agent_student.list_id;
        form.student_id=agent_student.id;
        this.toggle_list_request_form();

    },
    save_list_request: async function(){

        var ref=this;
        var jq=ref.jq();
        var url=ref.url('api/v1/university/ajax/save_student_list_request');

        try{
            ref.wait_me('.sidebar-form');
            var res=await jq.post(url, ref.form.list_request);
            //ref.toggle_list_comment_form();
            ref.alert(res.msg);
            ref.close_new_request_form();
            ref.get_student_list_requests();
        }catch(err){
            ref.alert(ref.err_msg(err), 'error');
        }finally{
            ref.wait_me('.sidebar-form', 'hide');
        }

    },
    get_student_list_requests: async function(){

        var ref=this;
        var jq=ref.jq();
        var form=ref.form.list_request;

        var qstr={
            list_id: form.list_id,
            student_id: form.student_id
        }

        var url=ref.url('api/v1/university/ajax/get_student_list_requests');

        try{
            ref.list.student_list_requests=[];
            ref.wait_me('.list-requests-section');
            var res=await jq.get(url, qstr);
            ref.list.student_list_requests=res.data.student_list_requests;
        }catch(err){
            ref.alert(ref.err_msg(err), 'error');
        }finally{
            ref.wait_me('.list-requests-section', 'hide');
        }

    },
    close_new_request_form: function(){

      var form=this.form.list_request;
      form.show_form=false;
      form.message='';

    },
    show_list_req_details:function(list_req){

      var ref=this;
      ref.info.active_list_req=list_req;
      ref.flag.show_list_req_details=true;
      ref.toggle_comment_form(false);
      ref.get_list_req_comments()

    },
    close_list_req_details: function(){

      var ref=this;
      ref.info.active_list_req={};
      ref.flag.show_list_req_details=false;
      ref.list.list_req_comments=[];

    },
    toggle_comment_form: function(overwrite=null){

      var ref=this;
      var form=ref.form.list_req_comment;

      if(overwrite===null){        
        form.show_form=!form.show_form;
      }else if(overwrite){
        form.show_form=true;
      }else{
        form.show_form=false;
      }

      if(form.show_form){
        form.list_request_id=ref.info.active_list_req.id;
        form.comment='';
      }else{
        form.list_request_id='';
        form.comment='';
      }

    },
    get_list_req_comments: async function(){

        var ref=this;
        var jq=ref.jq();

        var qstr={
            list_request_id: ref.info.active_list_req.id
        }

        var url=ref.url('api/v1/university/ajax/get_student_list_req_comments');

        try{
            ref.list.list_req_comments=[];
            ref.wait_me('.req-comments-section');
            var res=await jq.get(url, qstr);
            ref.list.list_req_comments=res.data.list_req_comments;
        }catch(err){
            ref.alert(ref.err_msg(err), 'error');
        }finally{
            ref.wait_me('.req-comments-section', 'hide');
        }

    },
    save_list_req_comment: async function(){

      var ref=this;
      var jq=ref.jq();
      var url=ref.url('api/v1/university/ajax/save_student_list_req_comment');

      try{
        ref.wait_me('.sidebar-form');
        var res=await jq.post(url, ref.form.list_req_comment);
        //ref.toggle_list_comment_form();
        ref.alert(res.msg);
        ref.toggle_comment_form(false);
        ref.get_list_req_comments();
      }catch(err){
        ref.alert(ref.err_msg(err), 'error');
      }finally{
        ref.wait_me('.sidebar-form', 'hide');
      }

    },
    toggle_change_list_status: function(row){

      var ref=this;
      var form=ref.form.list_req_status;
      var change_status=row.change_status;
      ref.list.student_list_requests.forEach(row=>row.change_status=false);

      row.change_status=!change_status;

      if(row.change_status){
        form.id=row.id;
        form.status=row.status
      }else{
        form.id='';
        form.status='';
      }

    },
    update_list_req_status: async function(){

        var ref=this;
        var jq=ref.jq();
        var url=ref.url('api/v1/university/ajax/update_list_req_status');

        try{
            ref.wait_me('.sidebar-form');
            var res=await jq.post(url, ref.form.list_req_status);
            ref.alert(res.msg);
            ref.get_student_list_requests();
        }catch(err){
            ref.alert(ref.err_msg(err), 'error');
        }finally{
            ref.wait_me('.sidebar-form', 'hide');
        }

    }
  }
};
</script>

<style scoped>
.comment-block{
  padding: 5px;
  background-color: rgb(255, 255, 255);
  box-shadow: 0 4px 24px 0 rgb(34 41 47 / 10%);
  margin-top: 8px;
  border-radius: 25px;
}
</style>
