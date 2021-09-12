<template>
<section class="dashboard">
    <main-layout>

    </main-layout>
</section>
</template>

<script>

import MainLayout from './MainLayout.vue';
import feather from 'feather-icons';

export default{
    name: 'Dashbaord',
    components:{
        MainLayout
    },
    data:()=>{
        return {};
    },
    methods:{},
    mounted: function(){
        feather.replace();
    }
}
</script>
