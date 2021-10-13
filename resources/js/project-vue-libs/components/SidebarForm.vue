<template>
    <div class="sidebar-div row" v-show="show_sidebar">
            <div class="container">
                <div class="overlay col-lg-9 col-md-7" v-on:click="toggle_sidebar()"></div>
                <div class="sidebar-form col-lg-3 col-md-5">
                    <!-- <h4 class="card-title" v-if="title">{{ title }}
                        <button type="button" v-on:click="toggle_sidebar()" class="close">
                            <x-icon size="1.5x" class="custom-class"></x-icon>
                        </button>
                    </h4> -->
                    <button type="button" v-on:click="toggle_sidebar()" class="close">
                        <x-icon size="1.5x" class="custom-class"></x-icon>
                    </button>
                    <slot></slot>
                </div>
            </div>
        </div>
</template>

<script>
import { XIcon } from 'vue-feather-icons'

export default{
    name: 'SidebarForm',
    props:{
        show_sidebar:{
            type: Boolean,
            default: false
        },
        title: String,
    },
    components:{
        XIcon
    },
    data () {
        return {
            showModal: false,
        }
    },
    methods:{
        toggle_sidebar: function(){
            this.$emit('toggle-sidebar', !this.show_sidebar);
        }
    }
}
</script>

<style scoped>

    .sidebar-div {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 9999;;
    }
    .overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 1;
        background: #66666663;
        z-index: 99999;
        transition: 1s ease;
    }
    .sidebar-form {
        /* float: right; */
        height: 100% !important;
        position: fixed !important;
        top: 0px !important;
        right: 0px !important;
        z-index: 999999;
        background: #fff;
        padding: 20px;
        box-shadow: 5px 5px 20px -5px #000;
        /* transition: transform 2s;
         */
    }
</style>
