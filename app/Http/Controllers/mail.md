

How to Send Mail in Laravel 12 Using Gmail SMTP Step-by-Step Tutorial

In this tutorial, we’ll show you How to Send Mail in Laravel 12 Using Gmail SMTP Step-by-Step Tutorial.
Laravel supports multiple email drivers including SMTP, Mailgun, Postmark, Resend, Amazon SES, and Sendmail. This flexibility allows you to send emails through both local and cloud-based services.This tutorial focuses only on sending emails using Gmail SMTP with Laravel 12.

In this step-by-step guide, you will learn:

How to configure Gmail SMTP with Laravel 12

How to create a custom HTML email template

How to send an email using this template

And we’ll include screenshots along the way to help you follow along easily

Whether you’re a beginner just starting out or an experienced developer, this guide will help you implement email functionality in your Laravel project with ease.

Steps for How to Send Mail in Laravel 12 Using Gmail SMTP
Step 1: Install Laravel 12
Step 2: Set Up Gmail App for SMTP
step 3: Mail Configration 
Step 4: Create Mail Class
Step 5: Create Controller
Step 6: Create Routes
Step 7: Create Blade View
Step 8: Run Laravel App

Step 1: Install Laravel Project
If you’ve already installed Laravel, you can skip this step. To create a new Laravel project, run the following command:
composer create-project laravel/laravel send-mail-using-gmail-smtp

step 2:
When the Laravel project is installed successfully, the next step is:

Sign in with your Gmail account.

Go to My Account: https://myaccount.google.com/

On the sidebar, click Security.

Check 2-Step Verification. If it's not enabled, enable it first. If 2-Step Verification is already enabled, proceed to the next step.

Search for App Passwords in the top search bar and go to the App Passwords page.

Enter your app name (I am using SMTP) and click the Create button. A password will be generated—copy this password.


step 3:
Open the .env file
Add the copied password to the MAIL_PASSWORD variable. Make sure there are no spaces between the password characters, as this can cause an error. Add the other details as shown below:

MAIL_MAILER=smtp
MAIL_SCHEME=null
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=itstuffsolutions@gmail.com
MAIL_PASSWORD=nildajxuydiixvba
MAIL_FROM_ADDRESS="itstuffsolutions@gmail.com"
MAIL_FROM_NAME=itstuffsolutions

step 4:
In this step, we will create a laravel mail class. The mail class is used to handle the process of sending emails. We’ll pass the user's email data and the view path for the email template in this class. To generate the mail class, run the command below:
php artisan make:mail sendEmail
This command will create a SendEmail class. I have modified this file by adding a $mailData parameter to the constructor and specifying the view path for the email.


step 5:

Now, create a controller to send the mail. Run the below command to create the SendEmailController:
php artisan make:controller SendEmailController

In this controller, I have created a function named sendMail(). Inside this function, I added a mailData variable containing the user's email data and passed this data to the SendEmail class.
Now open App\Http\Controllers\SendEmailController.


step 6:
In this step, we will create a route to send the email. Open the web.php file:
routes/web.php

step 7:
In this step, we will create the email view and define the content we want to send.

resources\views\mail\send_Email.blade.php

step 8:
When all the steps are completed, run the command below to start the Laravel development server:
php artisan serve
Open your browser, copy and paste the URL shown below, and hit Enter.
You will see the output displayed.


how-to-send-mail-in-laravel-12-using-gmail-smtp-step-by-step-tutorial-


no any tutorial many related but not tutorial "Laravel middleware except example","Laravel route except example"






duplicate 
To create a new Laravel project, run the following command:

 If it is already enabled, proceed to the next step.

 Search for App Passwords in the top search bar and go to the App Passwords page.
 In this step, we will create a mail class. 
  Run the following command to create the SendEmailController: