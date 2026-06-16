<!--Header-->
<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
<link rel="stylesheet" type="text/css" href="css/bistro-icons.css">
<link rel="stylesheet" type="text/css" href="css/animate.min.css">
<link rel="stylesheet" type="text/css" href="css/settings.css">
<link rel="stylesheet" type="text/css" href="css/navigation.css">
<link rel="stylesheet" type="text/css" href="css/owl.carousel.css">
<link rel="stylesheet" type="text/css" href="css/owl.transitions.css">
<link rel="stylesheet" type="text/css" href="css/jquery.fancybox.css">
<link rel="stylesheet" type="text/css" href="css/zerogrid.css">

<link rel="stylesheet" type="text/css" href="css/loader.css">
<link rel="shortcut icon" href="images/dcutlogo.png">
<style>
/* ============= Header =============== */
/**----- Fonts ----**/

@font-face {
    font-family: 'BebasRegular';
    src: url('../fonts/bebas-webfont.eot');
    src: url('../fonts/bebas-webfont.woff') format('woff'),
         url('../fonts/bebas-webfont.ttf') format('truetype'),
         url('../fonts/bebas-webfont.svg') format('svg');
    font-weight: normal;
    font-style: normal;
}

@font-face {
    font-family: 'open_sansregular';
    src: url('../fonts/opensans-regular-webfont.eot');
    src: url('../fonts/opensans-regular-webfont.eot?#iefix') format('embedded-opentype'),
         url('../fonts/opensans-regular-webfont.woff2') format('woff2'),
         url('../fonts/opensans-regular-webfont.woff') format('woff'),
         url('../fonts/opensans-regular-webfont.ttf') format('truetype'),
         url('../fonts/opensans-regular-webfont.svg#open_sansregular') format('svg');
    font-weight: normal;
    font-style: normal;
}
@font-face {
    font-family: 'open_sansbold';
    src: url('../fonts/opensans-bold-webfont.eot');
    src: url('../fonts/opensans-bold-webfont.eot?#iefix') format('embedded-opentype'),
         url('../fonts/opensans-bold-webfont.woff2') format('woff2'),
         url('../fonts/opensans-bold-webfont.woff') format('woff'),
         url('../fonts/opensans-bold-webfont.ttf') format('truetype'),
         url('../fonts/opensans-bold-webfont.svg#open_sansbold') format('svg');
    font-weight: normal;
    font-style: normal;
}
@font-face {
    font-family: 'open_sanssemibold';
    src: url('../fonts/opensans-semibold-webfont.eot');
    src: url('opensans-semibold-webfont.eot?#iefix') format('embedded-opentype'),
         url('../fonts/opensans-semibold-webfont.woff2') format('woff2'),
         url('../fonts/opensans-semibold-webfont.woff') format('woff'),
         url('../fonts/opensans-semibold-webfont.ttf') format('truetype'),
         url('../fonts/opensans-semibold-webfont.svg#open_sanssemibold') format('svg');
    font-weight: normal;
    font-style: normal;
}

/*General Styling*/
body{
	padding:0;
	margin:0;
	color:#111111;
	position: relative;
	font-family: 'open_sansregular';
	overflow-x:hidden;
}
body,html{
	height:100%;
	width:100%;
}
ol, ul{
	margin:0;
	padding:0;
	list-style:none;
}
a, a:focus{
	color: inherit;
}
a, a:hover, a:focus{
	outline:none;
	text-decoration:none;
	color:inherit;
}
input{
	background:inherit;
	border:none;
	height:inherit;
	width:inherit;
}
h1,h2,h3,h4,h5,h6{
	margin:0;
}
h1{
	 font-family: 'BebasRegular';
	 font-size:54px;
	 color:#fff;
}
h2{
	font-family: 'BebasRegular';
	font-size:32px;
}

h3{
	font-size:20px;
}
h4{
	font-size:18px;
}
p{
	font-size:14px;
}
/*Placeholders*/
::-webkit-input-placeholder{
   color:#606060;
	font-family: 'open_sansregular';
}

:-moz-placeholder { /* Firefox 18- */
   color:#606060;
	font-family: 'open_sansregular';  
}
::-moz-placeholder {  /* Firefox 19+ */
   color:#606060; 
	font-family: 'open_sansregular'; 
}
:-ms-input-placeholder {  
   color:#606060;
	font-family: 'open_sansregular';  
}
textarea::-webkit-input-placeholder {
   color:#606060;
	font-family: 'open_sansregular';
}
 
textarea:-moz-placeholder {
   color:#606060;
	font-family: 'open_sansregular';  
}
 
textarea::-moz-placeholder {
   color:#606060;
	font-family: 'open_sansregular'; 
}
 
textarea:-ms-input-placeholder {  
   color:#606060;
	font-family: 'open_sansregular';  
}
/***   share common font family   ***/
.btn-common, .btn-common-white, #page_header .page_title h2.title, form.callus .btn-submit,
.footer_column h4, .newsletter .btn-submit, .btn-common, .widget h3, .red-btn, .procedure .procedure_content ul.research li{
	font-family: 'BebasRegular';
}
h3, #welcome ul.welcome_list li, .service_wrapper .items > li > a,
.procedure_content .items > li > a, .form-container form button{
   font-family: 'open_sanssemibold';
}
.padding{
	padding-bottom:100px;
	padding-top:100px;
}
.padding-top{
	padding-top:100px;
}
.padding-bottom{
	padding-bottom:100px;
}
.padding-half{
	padding-bottom:50px;
	padding-top:50px;
}
.no-margin{
	margin:0 !important;
}
.heading_space{
	margin-bottom:50px;
}
.half_space{
	margin-bottom:25px;
}
.heading_top{
	margin-top:25px;
}
.top40{
	margin-top:50px;
}
.bg_grey{
	background-color:#f6f6f6;
}
.color{
	color:#e25111;
	font-family:'BebasRegular' !important;
	}
.small_title {
	font-size:40px;
	line-height:72px;
	}	
	
.bg_bistro{
	background-color:#e25111;
}
.bg_black{
	background-color:#4e4e4e;
}
.heading{
	border-bottom:2px solid #e25111;
	padding-bottom:10px;
	display:inline-block;
}
hr{
	border-color:#b2b2b2;
	margin:-1px 0 0;
}
.dark{
	background:#191919;
}
.bg_bistro .heading{
	border-bottom:2px solid #fff;
}
.bg_bistro hr{
	border-color:#fff;
}
.bg_bistro .copyright{
	border-color:#fff;
}
.btn-common, .red-btn, .btn-common-whit, .orange-btn, .btn-common-white{
	border-radius:30px;
	line-height:1;
	font-size: 15px;
	display: inline-block;
}
.btn-common, .red-btn, .orange-btn, .btn-common-white{
  text-transform: capitalize;
}
.btn-common, .red-btn, .orange-btn, .btn-common-white, .btn-black{
  color: #fff;
}
.btn-common{
  background: #e25111;
  padding:12px 30px;
  letter-spacing:0.5px;
}
.btn-common:hover, .btn-common:focus{
	background: #000;
	color:#fff;	
}
.btn-common-white{
  background: #e25111;
  padding:12px 30px;
  letter-spacing:0.5px;
}
.btn-common-white:hover, .btn-common-white:focus{
	background: #fff;
	color:#e25111;	
}
.btn-white {
	background: #fff;
	color:#000;
}
.btn-white:hover {
	background: #e25111;
	color:#fff;
}	
.btn-black {
	background: #000;
	color:#fff;
}
.btn-black:hover, .btn-black:focus{background: #e25111;}	
.btn-orange {background: #e25111;}
.btn-orange:hover, .btn-black:focus{
	background: #000;
	color:#fff;
}
.red-btn{background: #e25111;}
.red-btn:hover, .red-btn:focus{ color:#fff;}
.btn-readmore{
	color:#121212;
	font-size:16px;
	display:inline-block;
}
/*for hover button*/
.button3{
  color:#fff;
  padding:12px 30px;
  display:inline-block;
}
.bg_bistro	.button3:hover, .bg_bistro .button3:focus{
	background:#111111;
}

/* wigdet */
ul.menu_widget{ margin-bottom:15px; }
ul.menu_widget li{ 
	font-size:16px;
	color:#fff;
	padding:10px 10px;
	background-color: #e25111;
	line-height:18px;
  text-align: center;
}
ul.menu_widget li:nth-child(2n+2){
	background:rgba(226, 81, 17, 0);
	color:#000000;
}
ul.menu_widget li > span{float:right;}
ul.tags{}
ul.tags li {
  display: inline-block;
  margin-bottom: 5px;
  margin-left: 1px;
}
ul.tags li a{
	display:block;
	padding:12px 20px;
	color:#111111;
	border:1px solid #c0c0c0;
}
ul.tags li a:hover, ul.tags li a:focus{
	background:#e25111;
	border:1px solid #e25111;
	color:#fff;
}
ul.social_icon{}
ul.social_icon li {
    display: inline-block;
}
ul.social_icon li a {
    display: block;
	 border:1px solid #fff;
	 border-radius:50%;
	 height:32px;
	 width:32px;
	 color:#fff;
	 font-size:18px;
	 line-height:32px;
	 text-align:center;
	 z-index:1;
    position: relative;
	 text-decoration: none;
}
ul.social_icon li a:after,
ul.social_icon li.black a:after{
   position: absolute;
   width: 100%;
   height: 100%;
   border-radius: 50%;
   content: '';
  -webkit-box-sizing: content-box;
  -moz-box-sizing: content-box;
   box-sizing: content-box;
  top:-1px;
  left:-1px;
  z-index: -1;
 -webkit-transition: -webkit-transform 0.2s, opacity 0.3s;
  -moz-transition: -moz-transform 0.2s, opacity 0.3s;
  transition: transform 0.2s, opacity 0.3s;
  
  -webkit-transform: scale(1.5);
  -moz-transform: scale(1.5);
  -ms-transform: scale(1.5);
  transform: scale(1.5);
  opacity: 0;
}

ul.social_icon li.black a.facebook:after,
ul.social_icon li a.facebook:after{
	background: #3b5998;
	border:1px solid #3b5998;
}
ul.social_icon li.black a.twitter:after,
ul.social_icon li a.twitter:after{
	background: #55acee;
	border:1px solid #55acee;
}
ul.social_icon li.black a.google:after,
ul.social_icon li a.google:after{
	background: #dd4b39;
	border:1px solid #dd4b39;
}
ul.social_icon li.black a:hover, ul.social_icon li.black a:focus,
ul.social_icon li a:hover, ul.social_icon li a:focus{
	color:#fff;
}	
ul.social_icon li a:hover::after, ul.social_icon li a:focus::after, ul.social_icon li.active a:after,
ul.social_icon li.black a:hover::after, ul.social_icon li.black a:focus::after{
  -webkit-transform: scale(1);
  -moz-transform: scale(1);
  -ms-transform: scale(1);
  transform: scale(1);
  opacity: 1;
}
ul.social_icon li.black a{
	border-color:#111111;
	color:#111111;
}
ul.widget_links{}
ul.widget_links li{ display:inline-block; margin-bottom:10px; }

ul.widget_links li a{
	font-size:14px;
}
ul.widget_links li a:before{
	content:"\f178";	
	font-family:fontawesome;
	display:inline-block;
	vertical-align:middle;
	margin-right:5px;
	font-size:9px;
}
ul.widget_links li a:hover, ul.widget_links li a:focus, ul.widget_links li.active a{
	color:#e25111;
}
.bg_bistro ul.widget_links li a:hover, .bg_bistro ul.widget_links li a:focus, .bg_bistro ul.widget_links li.active a{
	color:#e25111;
}

.datetimepicker-days .table-condensed thead > tr:first-child{
	background:#e25111;
	color:#fff;
}
.datetimepicker thead tr:first-child th:hover{
  background:#e25111;
}

a,
.btn-common, .btn-common-white, .button3, a,
ul.tags li a, ul.social_icon li a,
#back-top.show, #back-top:hover,
#main-navigation,#navigation.affix,
.navbar-default .navbar-nav > li > a,
.navbar-toggle{
	-moz-transition: all 0.3s ease-in-out;
  -ms-transition:all 0.3s ease-in-out;
  -o-transition:all 0.3s ease-in-out;
  -webkit-transition:all 0.3s ease-in-out;
  transition:all 0.3s ease-in-out;
}
#main-navigation {
  position:fixed;
  background:rgba(0, 0, 0, 0.50);
  margin-top:0px;
}
#navigation.affix {
  position: fixed;
  background-color:rgba(0, 0, 0, 0.73);
}
#main-navigation,#navigation.affix{
  top: 0;
  width: 100%;
  z-index:999;
}
.navbar-default {
  background-color: transparent;
  border-color: transparent;
}
.navbar , .navbar-default{
	  border:none;
}
.navbar {
  margin-bottom: 0;
  min-height: auto;
}
.navbar-collapse {
	overflow-x: visible !important;
}
.navbar-collapse.in {
	overflow-y: auto !important;
	height: auto !important;
	min-height:310px;
}
.navbar-brand {
  height: auto;
}

#main-navigation .navbar-brand{
	padding:10px 0;
}
#navigation.affix .navbar-brand{
	padding:14px 0;
}
.navbar-left {
	width:100%;
	text-align:center;
}
.navbar-left-1{
	float:left;
	width:50%;
	padding-right:60px;
	text-align:left;
}
.navbar-right-1{
	float:right;
	padding-left:60px;
	width:50%;
}
.navbar-left-1 > li{
  display: inline-block;
  float:none !important;
  text-align:left;
}
.navbar-right-1 > li{
  display: inline-block;
  float:none !important;
}
.logo-center{
  display: inline-block;
  float: none;
  left: 50%;
  position: absolute;
  top: 50%;
  -moz-transform: translate(-50%, -50%);
  -ms-transform: translate(-50%, -50%);
  -o-transform: translate(-50%, -50%);
  -webkit-transform: translate(-50%, -50%);
  transform: translate(-50%, -50%);
  max-width:140px;
  text-align:center;
}	
.logo-center > img{
	display:inline-block;
}

.navbar-default .navbar-nav > li > a {
  color: #fff;
  font-size: 16px;
  text-transform: uppercase;
  padding:10px 30px;
  border-radius:30px;
  font-family: 'BebasRegular';
  line-height:inherit;
  letter-spacing:0.5px;
}
.navbar-default .navbar-nav > li > a:hover, .navbar-default .navbar-nav > li > a:focus,
.navbar-default .navbar-nav > li.active > a, .navbar-default .navbar-nav > li.active > a:hover, .navbar-default .navbar-nav > li.active > a:focus,
.navbar-default .navbar-nav > .open > a, .navbar-default .navbar-nav > .open > a:focus, .navbar-default .navbar-nav > .open > a:hover{
	color:#fff;
}
.navbar-default .navbar-nav > li.active > a{
	background-color:rgba(0, 0, 0, 0.56);
}
.navbar-default .navbar-nav > .open > a, .navbar-default .navbar-nav > .open > a:focus, .navbar-default .navbar-nav > .open > a:hover,
.navbar-default .navbar-nav > li.active > a:hover, .navbar-default .navbar-nav > li.active > a:focus,
.navbar-default .navbar-nav > li > a:hover, .navbar-default .navbar-nav > li > a:focus{
	color:#e25111;
	background:#fff;
}
#main-navigation .navbar-default .navbar-nav > li a{
	margin-bottom:24px;
	margin-top:24px;
}
#navigation.affix .navbar-default .navbar-nav > li a{
	margin-top:39px;
}
.navbar-nav > li > .dropdown-menu{
	left:0;
	padding:0;
	border:none;
	min-width:200px;
	background-color:#fff !important;
}
.navbar-default .navbar-nav > li:last-child .dropdown-menu{
	left: inherit;
  right: 0;
}
.navbar-nav > li > .dropdown-menu > li > a{
	color:#0d0d0d;
	font-size:14px;
	padding:14px;
	border-bottom:1px solid #dbdbdb;
	margin:0 !important;
	
	-moz-transition:all 0.6s ease 0.1s;
  -webkit-transition:all 0.6s ease 0.1s;
  -ms-transition:all 0.6s ease 0.1s;
  -o-transition:all 0.6s ease 0.1s;
  transition:all 0.6s ease 0.1s;
}
.navbar-nav > li > .dropdown-menu > li:last-child a{
	border-bottom:none;
	border-bottom-left-radius:4px;
	border-bottom-right-radius:4px;
}
.navbar-nav > li > .dropdown-menu > li > a:hover, .navbar-nav > li > .dropdown-menu > li > a:focus,
.navbar-default .navbar-nav .open .dropdown-menu > li > a:focus, 
.navbar-default .navbar-nav .open .dropdown-menu > li > a:hover{
	background:#e25111;
	color:#fff;
}

/* Toggle Nav transition*/
#main-navigation .navbar-toggle{
	top:10px;
}
#navigation.affix .navbar-toggle{
	top:5px;
}
.navbar-toggle{
  background: transparent !important;
  border: medium none;
  margin-right: 0;
  margin-top:15px;
}
.affix .navbar-toggle{
  margin-top:10px;
}
.navbar-toggle:hover {
  background: transparent !important;
}
.navbar-toggle .icon-bar {
  width: 22px;
  background-color:#fff !important;
}
.navbar-toggle .top-bar {
  transform: rotate(45deg);
  transform-origin: 10% 10%;
}
.navbar-toggle .middle-bar {
  opacity: 0;
  filter: alpha(opacity=0);
  /* Netscape */
  -moz-opacity: 0;
  /* Safari 1.x */
  -khtml-opacity: 0;
}
.navbar-toggle .bottom-bar {
  transform: rotate(-45deg);
  transform-origin: 10% 90%;
}
.navbar-toggle.collapsed .top-bar {
  transform: rotate(0);
}
.navbar-toggle.collapsed .middle-bar {
  filter: alpha(opacity=100);
  -moz-opacity: 1;
  -khtml-opacity:1;
  opacity: 1;
}
.navbar-toggle.collapsed .bottom-bar {
  transform: rotate(0);
}
</style>
<!--Header-->
<header id="main-navigation">
  <div id="navigation" data-spy="affix" data-offset-top="20">
    <div class="container">
      <div class="row">
      <div class="col-md-12">
        <nav class="navbar navbar-default">
          <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#fixed-collapse-navbar" aria-expanded="false"> 
            <span class="icon-bar top-bar"></span> <span class="icon-bar middle-bar"></span> <span class="icon-bar bottom-bar"></span> 
            </button>
            <div>
           <a class="navbar-brand" href="indexc.html"><img src="images/dcutlogo.png" alt="logo" class="img-responsive"></a>
          </div>
         </div>
        
            <div id="fixed-collapse-navbar" class="navbar-collapse collapse navbar-right">
              <ul class="nav navbar-nav">
                <li><a href="indexb.php">Home</a></li>
                <li><a href="incoming_orders.php">Order In</a></li>
                <li class="dropdown">
                  <a href="javascript:void(0)" class="dropdown-toggle" data-toggle="dropdown">Profile <span class="caret"></span></a>
                  <ul class="dropdown-menu">
                    <li><a href="settingb.php">Setting</a></li>
                    <li><a href="history.php">History</a></li>
                    <li><a href="logout.php">Log Out</a></li>
                  </ul>
                </li>
              </ul>
            </div>
         </nav>
         </div>
       </div>
     </div>
  </div>
</header>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>