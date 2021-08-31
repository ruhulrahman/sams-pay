<template>
	<sams-pay-university base_url="http://sams-pay.test:8000"></sams-pay-university>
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