<?php
session_start();


if(!isset($_SESSION['myName'])){
  echo 'no name entered'; 
}
echo  $_SESSION['myName'];