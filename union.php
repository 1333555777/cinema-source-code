<?php
$code = range(0,9);
if(($aik_union_open=='1')||(($aik_union_open=='3')&&($code>4))){
	$union_p=1;
$num = range(0,19);
shuffle($num);

$info=file_get_contents('http://demo.dataoke.com/index.php?r=nine');
$info = strstr($info, '<div class="swiper_center">') ;
//print_r($info);
$vname='#<a class="text" href="(.*?)" >(.*?)</a>#';                        
$imgg='#<img src="(.*?)" alt="">#';
$quanh='#<span>(.*?)</span>#';
preg_match_all($vname,$info,$namearr);
preg_match_all($imgg,$info,$imggarr);   
preg_match_all($quanh,$info,$quanharr); 
           $img=$imggarr[1];//取出图片链接
           $name=$namearr[2];//取出名字
		   $iidd=$namearr[1];//取出名字
		   $daih=$quanharr[1]; 
		   $unionurl=$aik_union_dtk;
		   $unionid=$aik_union_dtkid;
}elseif(($aik_union_open=='2')||(($aik_union_open=='3')&&($code<5))){	
$union_p=0; 
$num = range(0,39);
shuffle($num);

$info=file_get_contents('http://demo.jingtuitui.com/?r=real');
//$info = strstr($info, '<ul class="clearfix" style="margin-right: -17px;">') ;
//print_r($info);
$vname='#data-img="(.*?)" alt="(.*?)"#';                        
$lianjie='#class="main_icon_out" href="/(.*?)"#';
$quan='#<span class="price_new_c">￥(.*?)</span>#';
$quanh='#<span class="price_new_a">￥(.*?)</span>#';
preg_match_all($vname,$info,$namearr);
preg_match_all($lianjie,$info,$lianarr);  
preg_match_all($quan,$info,$quanarr);   
preg_match_all($quanh,$info,$quanharr); 
           $img=$namearr[1];//取出图片链接
           $name=$namearr[2];//取出名字
		   $iidd=$lianarr[1];//取出链接
		   $daiq=$quanarr[1];//优惠券
		   $daih=$quanharr[1];
		   $unionurl=$aik_union_jtt;
		   $unionid='';
}