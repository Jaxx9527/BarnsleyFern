<?php



$imageObj = imagecreatetruecolor(1800, 3000);
$white = imagecolorallocate($imageObj, 77, 77, 77);
imagefill($imageObj, 0, 0, $white);


           
$green = imagecolorallocate($imageObj, 0, 255, 0);            

$x=0;
$y=0;







function T(&$x,&$y,$a,$b,$c,$d,$e,$f) {
  
    $x_old = $x;
    $y_old = $y;
    $x = $a * $x_old + $b * $y_old + $e;
    $y = $c * $x_old + $d * $y_old + $f;


}




for ($i=0;$i<952700;$i++){
$j=rand(0,99);


if($j<=82){
	T($x,$y,0.86,0.03,-0.03,0.86,0,1.5);
	
	
	
}else if ($j<=90){
		T($x,$y,0.2,-0.25,0.21,0.23,0,1.5);

}else if ($j==99){
			T($x,$y,0,0,0,0.17,0,0);

}else{
			T($x,$y,-0.15,0.27,0.25,0.26,0,0.45);

}

          imageellipse($imageObj,$x*250+770,$y*250+250,0.7,0.7,$green); //x，y，寬，高

 }



imagepng($imageObj, 'output.png');

header("content-type: image/png"); 
imagepng($imageObj);



