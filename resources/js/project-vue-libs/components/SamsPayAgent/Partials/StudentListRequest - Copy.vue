<template>
  <section class="root">
    <sidebar-form
      :show_sidebar="flag.show_list_request_form"
      v-on:toggle-sidebar="toggle_list_request_form()"
    >
      <div class="mb-1">
        <h5>
          <span class="align-middle">List Request</span>
          <span class="badge badge-primary hand ml-50">Add New</span>
        </h5>
      </div>

      <div class="row">
        <div class="col">
          <div class="table-responsive">
            <table class="table table-sm table-bordered">
              <thead>
                <tr>
                  <th>List Ref</th>
                  <th>Uni Ref</th>
                  <th>Status</th>
                  <th></th>
                </tr>
              </thead>
            </table>
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col">
          <b-tabs
            v-model="form.list_request.tab_index"
            v-on:activate-tab="list_request_active_tab"
          >
            <b-tab>
              <template #title>
                <home-icon></home-icon>
                University
              </template>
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
                    v-on:click="save_list_comment()"
                  >
                    Save
                  </button>
                </div>
              </div>

              <div
                class="comment-history"
                v-if="list.student_list_requests.length"
              >
                <div class="row">
                  <div class="col">
                    <strong>Comment History</strong>
                  </div>
                </div>
                <div class="row mt-1">
                  <div class="col">
                    <ul class="timeline ml-25">
                      <li
                        class="timeline-item"
                        v-for="row in list.student_list_requests"
                        :key="row.id"
                      >
                        <span
                          class="timeline-point timeline-point-indicator"
                        ></span>
                        <div class="timeline-event">
                          <div
                            class="
                              d-flex
                              justify-content-between
                              flex-sm-row flex-column
                              mb-sm-0 mb-1
                            "
                          >
                            <p v-html="row.message"></p>
                            <span
                              class="timeline-event-time mr-1"
                              v-html="row.created_at"
                            ></span>
                          </div>

                          <div class="media align-items-center">
                            <!-- <div class="avatar mr-50">
                                                    <img src="app-assets/images/portrait/small/avatar-s-9.jpg" width="38" height="38">
                                                </div> -->

                            <div class="avatar-wrapper">
                              <div class="avatar bg-light-info mr-1">
                                <span
                                  class="avatar-content"
                                  v-html="avatarText(row.added_by.name)"
                                  >MA</span
                                >
                              </div>
                            </div>

                            <div class="media-body">
                              <small
                                class="mb-0"
                                v-html="row.added_by.name"
                              ></small>
                              <!-- <p class="mb-0">CEO of Infibeam</p> -->
                            </div>
                          </div>
                        </div>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </b-tab>
            <b-tab>
              <template #title>
                <user-icon></user-icon>
                Agent
              </template>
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
                </div>
              </div>
              <div
                class="comment-history"
                v-if="list.student_list_requests.length"
              >
                <div class="row">
                  <div class="col">
                    <strong>Comment History</strong>
                  </div>
                </div>
                <div class="row mt-1">
                  <div class="col">
                    <ul class="timeline ml-25">
                      <li
                        class="timeline-item"
                        v-for="row in list.student_list_comments"
                        :key="row.id"
                      >
                        <span
                          class="timeline-point timeline-point-indicator"
                        ></span>
                        <div class="timeline-event">
                          <div
                            class="
                              d-flex
                              justify-content-between
                              flex-sm-row flex-column
                              mb-sm-0 mb-1
                            "
                          >
                            <p v-html="row.message"></p>
                            <span
                              class="timeline-event-time mr-1"
                              v-html="row.created_at"
                            ></span>
                          </div>

                          <div class="media align-items-center">
                            <!-- <div class="avatar mr-50">
                                                        <img src="app-assets/images/portrait/small/avatar-s-9.jpg" width="38" height="38">
                                                    </div> -->

                            <div class="avatar-wrapper">
                              <div class="avatar bg-light-info mr-1">
                                <span
                                  class="avatar-content"
                                  v-html="avatarText(row.added_by.name)"
                                  >MA</span
                                >
                              </div>
                            </div>

                            <div class="media-body">
                              <small
                                class="mb-0"
                                v-html="row.added_by.name"
                              ></small>
                              <!-- <p class="mb-0">CEO of Infibeam</p> -->
                            </div>
                          </div>
                        </div>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </b-tab>
          </b-tabs>
        </div>
      </div>
    </sidebar-form>
  </section>
</template>

<script>
import SidebarForm from "../../SidebarForm";
import { BTabs, BTab } from 'bootstrap-vue';
import { HomeIcon, UserIcon  } from 'vue-feather-icons'

export default {
  name: "StudentListRequest",
  props: ['list_id'],
  components: {
    SidebarForm,
    BTabs, BTab,
    HomeIcon, UserIcon,
  },
  data: () => {
    return {
      list: {
        student_list_requests:[]
      },
      form: {
        list_request:{
            show_form: false,
            student_id:'',
            visible_type:'user_type_university',
            message:'',
            list_id:'',
            tab_index:0
        }
      },
      flag: {
        show_list_request_form: false,
      },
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
      ref.flag.show_list_request_form = !ref.flag.show_list_request_form;

      if (!ref.flag.show_list_request_form) {
        form.visible_type = "user_type_university";
        form.message = "";
        form.list_id = "";
        form.tab_index = 0;
      } else {
        ref.get_student_list_requests();
      }
    },
    open_list_request_form: function(agent_student_list){

        var ref=this;
        var form=ref.form.list_request;
        form.list_id=agent_student_list.id;
        this.toggle_list_request_form();

    },
    save_list_request: async function(){

        var ref=this;
        var jq=ref.jq();
        var url=ref.url('api/v1/university/ajax/save_student_list_comment');

        try{
            ref.wait_me('.sidebar-form');
            var res=await jq.post(url, ref.form.list_request);
            //ref.toggle_list_comment_form();
            ref.form.list_request.message='';
            ref.alert(res.msg);
            ref.get_student_list_comments();
        }catch(err){
            ref.alert(ref.err_msg(err), 'error');
        }finally{
            ref.wait_me('.sidebar-form', 'hide');
        }

    },
    list_request_active_tab: async function(index){

        var ref=this;
        var form=ref.form.list_request;

        if(index===0){ //Selected university visible type
            form.visible_type="user_type_university";
        }else if(index===1){ //Selected agent visible type
            form.visible_type="user_type_agent";
        }

        ref.get_student_list_requests();

    },
    get_student_list_requests: async function(){

        var ref=this;
        var jq=ref.jq();
        var form=ref.form.list_request;

        var qstr={
            list_id: form.list_id,
            visible_type: form.visible_type
        }

        var url=ref.url('api/v1/university/ajax/get_student_list_comments');

        try{
            ref.list.student_list_requests=[];
            ref.wait_me('.comment-history');
            var res=await jq.get(url, qstr);
            ref.list.student_list_requests=res.data.student_list_comments; 
        }catch(err){
            ref.alert(ref.err_msg(err), 'error');
        }finally{
            ref.wait_me('.comment-history', 'hide');
        }

    }
  }
};
</script>
