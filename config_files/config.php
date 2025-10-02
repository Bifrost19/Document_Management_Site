<?php
$env = 'aws';

if($env == 'aws')
{
    define("DB_HOST", "mydocs1db.cyt1hctn2h0r.us-east-1.rds.amazonaws.com");
    define("DB_USER", "admin");
    define("DB_PASSWORD", "awspassword123!");
    define("DB_NAME", "mydocs1db");
}
else
{
    define("DB_HOST", "localhost");
    define("DB_USER", "root");
    define("DB_PASSWORD", "");
    define("DB_NAME", "data_management");
}
?>