<?php
	$conn=mysqi_connect('localhost','root','','try');
	if($conn){
		echo "successfull";
	}
		else{
			echo "not connected";
			exit();
		}
	
?>