<template>
    <div class="sidebar-form shadow animate__animated" :class="show_sidebar?'animate__fadeInRight':'d-none'">
        <div class="sidebar-form-body">
            <div class="row border-bottom">
                <div class="col">
                    <span class="fa-stack fa-lg hand animate__animated animate__rotateIn" v-on:click="toggle_sidebar()">
                    <i class="fa fa-circle fa-stack-2x text-light"></i>
                    <i class="fa fa-chevron-right fa-stack-1x text-info"></i>
                    </span>
                    <strong v-html="title"></strong>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <slot></slot>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
export default{
    name: 'SidebarForm',
    props:{
        show_sidebar:{
            type: Boolean,
            default: false
        },
        title: String
    },
    methods:{
        toggle_sidebar: function(){
            this.$emit('toggle-sidebar', !this.show_sidebar);
        }
    }
}
</script>

<style scoped>

.sidebar-form{
  /* float: right; */
  height: 100%;
  width: 360px;
  position: fixed;
  top: 63px;
  right: 0px;
  background-color: #f1f1f1;
  /* padding: 8px; */
  /* border: 0.5px solid #666; */
  z-index: 9999;
}

.sidebar-form >.sidebar-form-body{
  background-color: #fff;
  margin: 8px;
  padding: 8px;
  border-radius: 5px;
  /* overflow: scroll; */
  /* max-height: 500px; */
  max-height: 80vh;
  overflow-x: hidden; /* Hide horizontal scrollbar */
  overflow-y: auto;
}

.sidebar-form-body::-webkit-scrollbar {
    width: 6px;
}
 
.sidebar-form-body::-webkit-scrollbar-track {
    background-color: #e4e4e4;
    border-radius: 100px;
}
 
.sidebar-form-body::-webkit-scrollbar-thumb {
    background-color: #2f55d4;
    border-radius: 100px;
}
</style>
