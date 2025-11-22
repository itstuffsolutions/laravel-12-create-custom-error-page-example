<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Mail;
use App\Mail\sendEmail;

class SendEmailController extends Controller
{
    public function sendMail()
    {
        $mailData = [
        'title'=>"Welcome to Itstuffsolutions.io",
        'name'=>'Itstuffsolutions',
        'url'=>'https://itstuffsolutiotions.io/post/',
        ];
        try{
        Mail::to("itstuffsolutions@gmail.com")->send(new sendEmail( $mailData));
        return "Email Send Successfully";
        
         } catch (Exception $e) {
        // Failure message with error
        return "Fail to Send Mail ". $e->getMessage();
        
    }
       
    }
}
