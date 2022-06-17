<template>
	<section class="agency-list">
		<main-layout>
            <!-- BEGIN: Content-->

			<div class="card mt-2">
				<div class="card-body">
					<div class="row" id="print_area">
						<div class="col-md-12">
							<div class="invoice_header">
								<img :src="cn(store_uni, 'logo_url', '-')" class="img-responsive" v-on:error="img_on_error"/>
								<h3>International Education Counselling Centre (IECC)</h3>
								<p>House 39, Road 17/A, Block-E, Banani, Dhaka, Bangladesh</p>
								<p>Dhaka Office, House 39, Road 17/A, Block-E, Banani, Dhaka Bangladesh.</p>
								<p>
									Phone: +880 2 222 286 429 , Mobile: +880 1885 990990 , <br />
									Email: finance@iecc.co.uk
								</p>
							</div>
							<hr style="border-top-color: #777676;border-width: 4px;" />
						</div>
						<div class="col-md-12">
							<div class="invoice_body">
								<div class="row">
									<div class="col">
										<table class="table info_table">
											<thead>
												<tr>
													<td class="td_one">Invoice</td>
													<td class="td_two">:</td>
													<td class="td_three">20220490</td>
												</tr>
												<tr>
													<td class="td_one">Supplier</td>
													<td class="td_two">:</td>
													<td class="td_three">International Education Counselling Centre Ltd</td>
												</tr>
												<tr>
													<td class="td_one">Date</td>
													<td class="td_two">:</td>
													<td class="td_three">03 Apr 2022</td>
												</tr>
												<tr>
													<td class="td_one">To</td>
													<td class="td_two">:</td>
													<td class="td_three">
														University of Portsmouth
													</td>
												</tr>
												<tr>
													<td class="td_one">PO No.</td>
													<td class="td_two">:</td>
													<td class="td_three"></td>
												</tr>
												<tr>
													<td class="td_one">Invoice Type</td>
													<td class="td_two">:</td>
													<td class="td_three">
														Commission
													</td>
												</tr>
											</thead>
										</table>
									</div>
									<div class="col">
										<table class="table info_table">
											<thead>
												<tr>
													<td class="td_one1">A/C Name</td>
													<td class="td_two">:</td>
													<td class="td_three">INTERNATIONAL EDUCATION COUNSELLING CENTRE LTD</td>
												</tr>
												<tr>
													<td class="td_one1">Bank Name</td>
													<td class="td_two">:</td>
													<td class="td_three">Dubai Islamic Bank</td>
												</tr>
												<tr>
													<td class="td_one1">Account Number</td>
													<td class="td_two">:</td>
													<td class="td_three">097521207039602</td>
												</tr>
												<tr>
													<td class="td_one1">IBAN Number</td>
													<td class="td_two">:</td>
													<td class="td_three">AE800240097521207039602</td>
												</tr>
												<tr>
													<td class="td_one1">Swift Code</td>
													<td class="td_two">:</td>
													<td class="td_three">DUIBAEAD</td>
												</tr>
												<tr>
													<td class="td_one1">Bank Address</td>
													<td class="td_two">:</td>
													<td class="td_three">Al Islami Plus SZR BRANCH, Dubai, United Arab Emirates</td>
												</tr>
											</thead>
										</table>
									</div>
									<div class="col-md-12">
										<strong class="university_name">
											<i class="fa fa-university mr-1" aria-hidden="true"></i>
											University of Portsmouth
										</strong>

										<table class="table color_table" id="export_csv">
											<thead>
												<tr>
													<th>Sl.</th>
													<th>Name</th>
													<th>DOB</th>
													<th>Uni Name</th>
													<th>Uni Ref</th>
													<th>Start</th>
													<th>Level</th>
													<th>Subject</th>
													<th>Tuition Fee</th>
													<th>%</th>
													<th>Commission(GBP)</th>
													<th>Bonus</th>
													<th>Previously Paid</th>
													<th>Payable Now</th>
												</tr>
											</thead>
											<tbody>
												<tr>
													<td>1</td>
													<td>
														Shompa Rani Das
													</td>
													<td>
														01 Jan 1996
													</td>
													<td>
														University of Portsmouth
													</td>
													<td>
														2095724
													</td>
													<td>
														Jan 2022
													</td>
													<td>
														Masters
													</td>
													<td>
														Msc Clinical Exercise Science
													</td>
													<td class="text-right">
														13900
													</td>
													<td>
														15%
													</td>
													<td class="text-right">2085</td>
													<td class="text-right">0</td>
													<td></td>
													<td class="text-right">2,085.00</td>
												</tr>
												<tr>
													<td>2</td>
													<td>
														Sayada Tanzina Akter
													</td>
													<td>
														08 Sep 1997
													</td>
													<td>
														University of Portsmouth
													</td>
													<td>
														2098057
													</td>
													<td>
														Jan 2022
													</td>
													<td>
														Masters
													</td>
													<td>
														CLINICAL EXERCISE SCIENCE MSc
													</td>
													<td class="text-right">
														13900
													</td>
													<td>
														15%
													</td>
													<td class="text-right">2085</td>
													<td class="text-right">0</td>
													<td></td>
													<td class="text-right">2,085.00</td>
												</tr>
												<tr>
													<td>3</td>
													<td>
														Abdullah Ahmed Imtiaz
													</td>
													<td>
														02 Aug 1997
													</td>
													<td>
														University of Portsmouth
													</td>
													<td>
														2096339
													</td>
													<td>
														Jan 2022
													</td>
													<td>
														Masters
													</td>
													<td>
														MSc Logistics and Supply Chain Management
													</td>
													<td class="text-right">
														16000
													</td>
													<td>
														15%
													</td>
													<td class="text-right">2400</td>
													<td class="text-right">0</td>
													<td></td>
													<td class="text-right">2,400.00</td>
												</tr>
												<tr>
													<td>4</td>
													<td>
														Areful Haque Opu
													</td>
													<td>
														20 Jan 1996
													</td>
													<td>
														University of Portsmouth
													</td>
													<td>
														2093933
													</td>
													<td>
														Jan 2022
													</td>
													<td>
														Masters
													</td>
													<td>
														MSc International Business and Management
													</td>
													<td class="text-right">
														14700
													</td>
													<td>
														15%
													</td>
													<td class="text-right">2205</td>
													<td class="text-right">0</td>
													<td></td>
													<td class="text-right">2,205.00</td>
												</tr>
												<tr>
													<td>5</td>
													<td>
														Md. Junad Ahmed Tapadar
													</td>
													<td>
														25 Oct 1993
													</td>
													<td>
														University of Portsmouth
													</td>
													<td>
														2098945
													</td>
													<td>
														Jan 2022
													</td>
													<td>
														Masters
													</td>
													<td>
														MSc Logistics and Supply Chain Management
													</td>
													<td class="text-right">
														16000
													</td>
													<td>
														15%
													</td>
													<td class="text-right">2400</td>
													<td class="text-right">0</td>
													<td></td>
													<td class="text-right">2,400.00</td>
												</tr>
												<tr>
													<td>6</td>
													<td>
														Bushratul Jannath
													</td>
													<td>
														22 Sep 1995
													</td>
													<td>
														University of Portsmouth
													</td>
													<td>
														2095346
													</td>
													<td>
														Jan 2022
													</td>
													<td>
														Masters
													</td>
													<td>
														MA Business Communication for International Leadership
													</td>
													<td class="text-right">
														13900
													</td>
													<td>
														15%
													</td>
													<td class="text-right">2085</td>
													<td class="text-right">0</td>
													<td></td>
													<td class="text-right">2,085.00</td>
												</tr>
												<tr>
													<td>7</td>
													<td>
														Rakibul Islam
													</td>
													<td>
														14 Oct 1997
													</td>
													<td>
														University of Portsmouth
													</td>
													<td>
														2097622
													</td>
													<td>
														Jan 2022
													</td>
													<td>
														Masters
													</td>
													<td>
														MSc International Business and Management
													</td>
													<td class="text-right">
														14700
													</td>
													<td>
														15%
													</td>
													<td class="text-right">2205</td>
													<td class="text-right">0</td>
													<td></td>
													<td class="text-right">2,205.00</td>
												</tr>
												<tr>
													<td>8</td>
													<td>
														Farzana Kabir Zuti
													</td>
													<td>
														10 Nov 1994
													</td>
													<td>
														University of Portsmouth
													</td>
													<td>
														2095968
													</td>
													<td>
														Jan 2022
													</td>
													<td>
														Masters
													</td>
													<td>
														MSc Clinical Exercise Science
													</td>
													<td class="text-right">
														13900
													</td>
													<td>
														15%
													</td>
													<td class="text-right">2085</td>
													<td class="text-right">0</td>
													<td></td>
													<td class="text-right">2,085.00</td>
												</tr>
												<tr>
													<th colspan="13" class="text-right text-bold total_text">GRAND TOTAL (GBP)</th>
													<th class="text-right text-bold total_text">17,550.00</th>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

            <!-- END: Content-->
		</main-layout>
    </section>
</template>

<script>
import MainLayout from '../MainLayout.vue';
import feather from "feather-icons";
// import { BDropdown, BDropdownItem } from 'bootstrap-vue';
export default {
    name: "InvoiceDetails",
    metaInfo: {
        titleTemplate: "%s | InvoiceDetails"
    },
    components: {
		MainLayout
        // BDropdown, BDropdownItem
    },
    data: () => {
        return {};
    },
    computed:{
        store_auth_user:function(){
            return this.$store.state.site.auth_user;
        },
        store_uni: function(){
            return this.$store.state.site.university;
        },
        store_permissions: function () {
            return this.$store.state.site.auth_user.user_permissions
        }
    },
    methods: {
        gotoInvoiceDetailsPage: function () {
            this.$router.push('/settings/invoice-status')
        }
    },
    mounted: function() {
        feather.replace();
    }
};
</script>

<style type="text/css">
	.table .td_one{
        width: 20%;
        padding: 0px;
        border: 0px;
        height: auto;
        font-weight: 600;
    }
    .table .td_one1{
        width: 30%;
        padding: 0px;
        border: 0px;
        height: auto;
        font-weight: 600;
    }
    .table .td_two{
        width: 3%;
        padding: 0px;
        border: 0px;
        height: auto;
    }
    .table .td_three{
        width: 76%;
        padding: 0px;
        border: 0px;
        height: auto;
        text-align: left;
    }

    .badge-primary {
        border-color: transparent;
        background-color: rgba(11, 1, 70, 0.2);
        color: rgba(11, 1, 70, 1);
        padding: .5rem .7rem !important;
        border-radius: 30px;
        font-size: 14px !important;
    }

    .newTitleBtn {
        background-color: #2e58a6 !important;
        border-width: 1px !important;
        border-color: #2e58a6 !important;
        color: #fff !important;
        border-radius: 30px !important;
        padding: 1px 12px !important;
        height: 25px !important;
    }
    .newTitleBtn:hover {
        background-color: #fff !important;
        border-color: #2e58a6 !important;
        color: #2e58a6 !important;
    }


    .invoice_header{
        width: 500px;
        margin: 0 auto;
        text-align: center;
    }
    .invoice_header img{
        width: 105px;
    }
    .invoice_header h3{
        font-size: 15px;
        font-weight: bold;
        margin: 10px 0 5px;
    }
    .invoice_header p{
        margin-bottom: 3px;
        font-size: 14px;
        font-weight: 500;
    }
    .invoice_body h2{
        text-transform: uppercase;
        text-decoration: underline;
        font-size: larger;
    }
    .payment_table{
        margin-top: 30px;
    }
    .payment_table th{
        background: #fff !important;
        font-size: 12px !important;
    }
    .payment_table .total_text{
        font-size: 11px;
        font-weight: 600 !important;
    }
    .info_table .td_one, .info_table .td_one1{
        font-size: 13px !important
    }


    @media print {
        .color_table thead tr th {
            background-color: #e4e4e4 !important;
            -webkit-print-color-adjust: exact; 
        }
        .color_table tbody tr:nth-child(even) td {
            background-color: #f5f5f5 !important;
            -webkit-print-color-adjust: exact; 
        }
        .color_table tbody tr:last-child th {
            background-color: #9e9993 !important;
            -webkit-print-color-adjust: exact; 
        }
    }
    .color_table{
        margin-top: 30px;
    }
    .color_table thead tr th {
        font-weight: 700;
        font-size: 12px;
        background: #e4e4e4;
        padding: 6px 10px 5px;
        vertical-align: middle;
    }
    .color_table tbody tr td {
        font-size: 85%;
        height: 30px;
        padding: 5px 10px;
        border-top: none;
    }
    .color_table tbody tr:nth-child(even) td {
        background: #f5f5f5;
    }
    .color_table tbody tr:last-child th {
        background: #9e9993;
        text-align: right;
        font-weight: 700;
        font-size: 12px;
        color: #fff;
        letter-spacing: 0.5px;
    }
    .invoice_body .btn-group{
        /*margin-top: 30px;*/
        float: right;
        margin-bottom: 15px;
    }
    .invoice_body .university_name{
        font-weight: 700;
        font-size: 14px;
        color: #343434;
        letter-spacing: 0.5px;
        top: 2px;
        position: relative;
    }
    .invoice_body .university_name .fa{
        font-size: 13px;
    }
    .invoice_body .btn-group .btn{
        padding: 2px 10px;
        margin: 0 5px;
        background: #e4e4e4;
        color: #333333;
        font-weight: 400;
        font-size: 13px;
        border-color: #9e9993;
    }
    .invoice_body .btn-group .btn:last-child{
        margin: 0;
    }
    .invoice_body .btn-group .btn .fa{
        font-size: 12px;
    }


    .comment_box .attachments a .attachment{
      padding: 2px 7px;
      margin-left: 5px;
    }
    .comment_box .single_comment_user .attachments{
      float: right;
    }
    .comment_box .card-header .comment_counter{
      margin-bottom: 2px;
      color: #2e1153;
      font-size: 12px;
      padding: 1px 8px 0;
      border-radius: 50px;
      background-color: #fefefe;
      margin-left: 10px;
      font-weight: 700;
      top: -1px;
      position: relative;
      border: 1px solid #2e1153;
    }
    .comment_box .comment_form{
      display: flex;
      width: 100%;
    }
    .comment_box .comment_form .comment_form_left{
      width: 84%;
    }
    .comment_box .comment_form .comment_form_left textarea{
      background: #f2f3f5;
      height: 35px !important;
    }
    .comment_box .comment_form .comment_form_middle{
      width: 8%;
      text-align: right;
    }
    .comment_box .comment_form .comment_form_right{
      width: 8%;
      text-align: right;
    }
    .comment_form_middle .file-upload {
      display: inline-block;
    }

    .comment_form_middle .file-upload__label {
      display: block;
      padding: 7px 12px;
      color: #b6b4ca;
      background: #fff;
      border-radius: .4em;
      transition: background .3s;
      border: 1px dashed #e3e8ec;
      cursor: pointer;
    }
        
    .comment_form_middle .file-upload__input {
        position: absolute;
        /*left: 0;*/
        top: 0;
        right: 0;
        bottom: 0;
        font-size: 1;
        width:0;
        height: 100%;
        opacity: 0;
    }
    .comment_form_right .btn{
        padding: 7px 15px;
        background: #2e1153;
        border: none;
    }
    .comment_box .single_comment_admin, .comment_box .single_comment_user{
        background: #f2f3f5;
        margin: 15px 0;
        padding: 15px;
        display: flex;
        width: 100%;
    }
    .comment_box .single_comment_admin .comment_info_outer, .comment_box .single_comment_user .comment_info_outer {
      width: 68%;
    }
    .comment_box .single_comment_admin .comment_info_outer .comment_info, .comment_box .single_comment_user .comment_info_outer .comment_info {
        background: white;
        position: relative;
        -moz-border-radius: 10px;
        -webkit-border-radius: 10px;
        border-radius: 5px;
        padding: 15px;
    }
    .comment_box .single_comment_admin .comment_info_outer .comment_info p, .comment_box .single_comment_user .comment_info_outer .comment_info p {
      font-size: 14px;
      margin-bottom: 0;
    }
    .comment_box .single_comment_admin .comment_info_outer .comment_info:before, .comment_box .single_comment_user .comment_info_outer .comment_info:before {
       content:"";
       position: absolute;
       top: 0;
       width: 0;
       height: 0;
       border-top: 15px solid transparent;
       border-bottom: 15px solid transparent;
    }
    .comment_box .single_comment_admin .comment_info_outer .comment_info:before {
      left: 99%;
       border-left: 35px solid #fff;
    }
    .comment_box .single_comment_user .comment_info_outer .comment_info:before {
      right: 99%;
       border-right: 35px solid #fff;
    }
    .comment_box .single_comment_admin .user_info_outer, .comment_box .single_comment_user .user_info_outer {
      width: 32%;
    }
    .comment_box .single_comment_admin .user_info_outer .user_info, .comment_box .single_comment_user .user_info_outer .user_info {
      background: #2e1153;
      border-radius: 50px;
      color: #fff;
      align-self: center;
      padding: 10px;
      font-size: 13px;
      align-items: center;
      display: flex;
    }
    .comment_box .single_comment_admin .user_info_outer .user_info{
      margin-left: 45px;
    }
    .comment_box .single_comment_user .user_info_outer .user_info{
      margin-right: 45px;
    }
    .comment_box .single_comment_admin .user_info_outer .user_info img, .comment_box .single_comment_user .user_info_outer .user_info img{
      width: 30px; 
      border-radius: 40px;
      height: 30px;
      margin-right: 12px !important;
    }
    .comment_box .single_comment_admin .comment_info_outer .comment_info{
      text-align: left;
    }
    .comment_box .single_comment_user .comment_info_outer .comment_info{
      text-align: right;
    }
    .comment_box .single_comment_user .comment_info_outer .comment_info p{
      right: 15px;
    }
    .comment_box .single_comment_admin .user_info_outer .text-muted {
      margin-left: 55px;
      text-align: center;
    }
    .comment_box .single_comment_user .user_info_outer .text-muted {
      margin-right: 55px;
      text-align: center;
    }
    .comment_box .card-header h3, .activity_log_box .card-header h3{
    font-size: 13px; 
    font-weight: bold; 
    margin-bottom: 0; 
    color: #2e1153;
    } 
    .comment_box .comment_form .btn {
    border: 1px solid #2e1153 !important;
    padding: 8px 16px;
} 
    .comment_box .comment_form .btn:hover{
    background-color: #fff !important;
    border: 1px solid #2e1153 !important;
    color: #2e1153 !important;
    padding: 8px 16px;
  }
    .activity_log_box .single_activity_log{
    background: #f2f3f5;
    color: #827770;
    padding: 15px;
    font-size: 13px;
    font-weight: 500;
    border-radius: 0.25rem;
    margin-bottom: 15px;
}
.activity_log_box .single_activity_log:last-child{
  margin-bottom: 0;
}
.activity_log_box .card-body .activity_logs{
  max-height: 309px;
    overflow-y: auto;
    box-sizing: content-box;
    padding-right: 15px;
}
.activity_log_box .card-body .activity_logs::-webkit-scrollbar {
      width: 7px;
    }
    .activity_log_box .card-body .activity_logs::-webkit-scrollbar-track {
      background: #fff;
      border-radius: 5px;
    }
    .activity_log_box .card-body .activity_logs::-webkit-scrollbar-thumb {
      /*background: #00a8ff;*/
      background: linear-gradient(90deg, rgba(183,180,212,1) 0%, rgb(165 164 181) 0%, #fff 75%);
      border-radius: 5px;
    }
</style>