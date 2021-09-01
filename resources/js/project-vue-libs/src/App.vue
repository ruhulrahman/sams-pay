<template>
	<sams-pay-university base_url="http://192.168.0.100:8080"></sams-pay-university>
</template>

<script>


import SamsPayUniversity from '../components/SamsPayUniversity.vue';


export default {
	name: 'App',
	components:{
		'sams-pay-university': SamsPayUniversity
	}
}

</script>