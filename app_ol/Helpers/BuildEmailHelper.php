<?php

namespace App\Helpers;
use Carbon\Carbon;
use App\Mail\TestMail;
use App\Models\EcomNotificationHistory;
use App\Models\EcomBilling;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Models\EcomTenantNotificationHistory;

class BuildEmailHelper
{
    public static function sendDownloadBillingMail($name, $email)
    {
        $html = '<p style="font-size:15px; color:#555;">
                Thank you for downloading your Billing Invoice. We believe in transparency and look forward to a long-term collaboration.
            </p>
            <p style="font-size:15px; color:#555; margin-top:15px;">
                Please review the document at your convenience. If you have any questions regarding the terms or the onboarding process, feel free to reply to this email or call us at +91 8889620202.
            </p>
            <p style="font-size:15px; color:#555;">
                Warm regards,<br>
                <strong>Chalo Online Support</strong>
            </p>';

        self::sendMail(
            [
                'name' => $name,
                'message' => $html,
            ],
            'Your Chalo Online Billing Invoice',
            $email,
        );
    }

    public static function sendDownloadAgreementMail($validated)
    {

        $html = '<p style="font-size:15px; color:#555;">
                Thank you for downloading our Partnership Agreement. We believe in transparency and look forward to a long-term collaboration.
            </p>
            <p style="font-size:15px; color:#555; margin-top:15px;">
                Please review the document at your convenience. If you have any questions regarding the terms or the onboarding process, feel free to reply to this email or call us at +91 8889620202.
            </p>
            <p style="font-size:15px; color:#555;">
                Warm regards,<br>
                <strong>Chalo Online Support</strong>
            </p>';

        self::sendMail(
            [
                'name' => $validated['business_name'],
                'message' => $html,
            ],
            'Your Chalo Online Partnership Agreement',
            $validated['business_email'],
        );
    }

    public static function sendReviewMail($validated)
    {
        $html = '<p style="font-size:15px; color:#555;">'.$validated['review'].'</p>
           <p style="margin-top:20px; font-size:14px; color:#777;">
            Talk soon,<br>
            <strong>The Chalo Online</strong></p>';

        self::sendMail(
            [
                'name' => $validated['name'],
                'message' => $html,
            ],
            'User new review sent'
        );
    }

    public static function sendContactMail($validated, $email)
    {
        $html = '<p style="font-size:15px; color:#555;">Thank you for reaching out to us! We have received your message.
            One of our business experts will review your details and get back to you within 1 business day to discuss how we can help your local business grow online.</p>
            <p style="font-size:15px; color:#555;">Talk soon,<br>
            <strong>The Chalo Online</strong></p>';

        self::sendMail(
            [
                'name' => $validated['name'],
                'message' => $html,
            ],
            'We’ve Received Your Inquiry – Chalo Online',
            $email
        );
    }

    public static function sendPlanActiveMail($razorpay_payment_id, $email)
    {

        $html = '<p style="font-size:15px; color:#555;">Thank you for choosing Chalo Online. We are excited to help you take your business to the next level.
        Your payment for the '.$razorpay_payment_id.'has been successfully processed. Our team is now preparing your digital storefront. 
        You will receive a follow-up call within 24 hours to begin the cataloging process.</p>
        <p style="font-size:15px; color:#555; margin-top:15px;">
        Next Steps:
        </p>
        <p style="font-size:15px; color:#555; margin-top:15px;">
        Our account manager will contact you shortly.
        </p>
        <p style="font-size:15px; color:#555; margin-top:15px;">
        Please keep your product photos and price list ready.
        </p>
        <p style="font-size:15px; color:#555;">
        Warm regards,<br>
            <strong>The Chalo Online</strong>
        </p>';

        self::sendMail(
            [
                'name' => 'Dear Retailer,',
                'message' => $html,
            ],
            'Welcome to the Digital Future! Your Chalo Online Plan is Active',
            $email
        );
    }

    public static function sendFreeMail($validated)
    {
        $html = '<p style="font-size:15px; color:#555;">Thank you for showing interest in our 7-day free trial! We’ve received your details and are thrilled to help you digitize your shop.
            Once verified, our team will help you set up your initial product listing so you can start seeing results immediately.</p>
            <p style="margin-top:20px; font-size:14px; color:#777;">
            Best regards,<br>
            <strong>The Chalo Online Team</strong>
            </p>';

        self::sendMail(
            [
                'name' => $validated['name'],
                'message' => $html,
            ],
            'Almost there! Let’s set up your 7-Day Free Trial',
            $validated['email']
        );
    }

    public static function sendJoinUsMail($validated)
    {
        $html = '<p style="font-size:15px; color:#555;">Thank you for reaching out to us! We have received your message.
            One of our business experts will review your details and get back to you within 1 business day to discuss how we can help your local business grow online.
            </p>
            <p style="margin-top:20px; font-size:14px; color:#777;">
            Talk soon,<br>
            <strong>The Chalo Online Team</strong>
            </p>';

        self::sendMail(
            [
                'name' => $validated['name'],
                'message' => $html,
            ],
            'Your join us enquiry Saved Successfully',
            $validated['email']
        );
    }

    public static function sendBookDemoMail($validated)
    {
        $demo = Carbon::parse($validated['demo_time']);

        $date = $demo->toDateString();
        $time = $demo->toTimeString();
        $html = '
            <p style="font-size:15px; color:#555;">
            Get ready to see your business in a whole new light! We’ve successfully scheduled your free demo.
            </p>';

        $html .= '
            <table width="100%" style="margin-top:20px; border-collapse:collapse;">
                <tr>
                    <td style="padding:8px; border:1px solid #ddd;"><strong>Date</strong></td>
                    <td style="padding:8px; border:1px solid #ddd;">'.$date.'</td>
                </tr>
                <tr>
                    <td style="padding:8px; border:1px solid #ddd;"><strong>Time</strong></td>
                    <td style="padding:8px; border:1px solid #ddd;">'.$time.'</td>
                </tr>
            </table>

            <p style="font-size:15px; color:#555; margin-top:15px;">
            During this session, we will show you exactly how our platform works and how you can manage orders seamlessly.
            </p>

            <p style="margin-top:20px; font-size:14px; color:#777;">
            Best regards,<br>
            <strong>The Chalo Online Team</strong>
            </p>';

        self::sendMail(
            [
                'name' => $validated['name'],
                'message' => $html,
            ],
            'Confirmation: Your Chalo Online Demo is Scheduled',
            $validated['email']
        );
    }

    public static function sendOrderConfirmedMail($data)
    {
        // Build item rows (table body)
        $itemRows = '';
        $i = 1;

        foreach ($data['items'] as $item) {
            $itemRows .= "
                <tr>
                    <td style='border:1px solid #ddd; padding:8px; text-align:center;'>{$i}</td>
                    <td style='border:1px solid #ddd; padding:8px;'>{$item['title']}</td>
                    <td style='border:1px solid #ddd; padding:8px; text-align:center;'>{$item['qty']}</td>
                    <td style='border:1px solid #ddd; padding:8px;'>₹{$item['price']}</td>
                    <td style='border:1px solid #ddd; padding:8px;'>₹{$item['total']}</td>
                </tr>";
            $i++;
        }

        // HTML Email
        $html = "
        <!DOCTYPE html>
        <html>
        <head>
        <meta charset='UTF-8'>
        <title>Order Confirmed</title>
        </head>
        <body style='margin:0; padding:0; background:#f4f6f8; font-family:Arial, Helvetica, sans-serif;'>
        
        <table width='100%' cellpadding='0' cellspacing='0'>
        <tr>
        <td align='center' style='padding:20px 10px;'>
        
        <table style='width:100%; background:#ffffff; border-radius:8px; overflow:hidden;'>
        
        <tr>
        <td style='background:#263e9e; padding:20px; text-align:center;'>
        <h2 style='color:#ffffff; margin:0;'>Order Confirmed 🎉</h2>
        <p style='color:#e6e9ff; margin:5px 0 0;'>Thank you for shopping with {$data['shop_name']}</p>
        </td>
        </tr>
        
        <tr>
        <td style='padding:25px;'>
        <p>Dear <strong>{$data['customer_name']}</strong>,</p>
        <p style='color:#555;'>We’ve received your order and it is ready to collect.</p>
        
        <h3 style='color:#263e9e;'>Order Details</h3>
        
        <table width='100%' cellpadding='0' cellspacing='0' style='border-collapse:collapse; font-size:14px;'>
        <thead>
        <tr style='background:#f3f6ff;'>
        <th style='border:1px solid #ddd; padding:8px;'>#</th>
        <th style='border:1px solid #ddd; padding:8px;'>Product</th>
        <th style='border:1px solid #ddd; padding:8px;'>Qty</th>
        <th style='border:1px solid #ddd; padding:8px;'>Price</th>
        <th style='border:1px solid #ddd; padding:8px;'>Total</th>
        </tr>
        </thead>
        
        <tbody>
        {$itemRows}
        </tbody>
        
        <tfoot>
        <tr>
        <td colspan='4' style='padding:10px; text-align:right; font-weight:bold;'>Grand Total:</td>
        <td style='padding:10px; font-weight:bold;'>₹{$data['amount']}</td>
        </tr>
        </tfoot>
        </table>
        
        <p style='margin-top:15px;'>
        <strong>Delivery Address:</strong><br>
        {$data['address']}
        </p>
        
        <p style='margin-top:15px;'>📞 For help contact: <strong>{$data['mobile']}</strong></p>
        
        <p style='margin-top:25px;'>Regards,<br><strong>{$data['shop_name']}</strong></p>
        </td>
        </tr>
        
        <tr>
        <td style='background:#f0f2f7; padding:12px; text-align:center; font-size:12px; color:#777;'>
        This is an automated email. Please do not reply.
        </td>
        </tr>
        
        </table>
        
        </td>
        </tr>
        </table>
        
        </body>
        </html>";

        $res = self::sendMail(
            ['name' => $data['customer_name'], 'message' => $html],
            "Order Confirmed 🎉 | {$data['shop_name']}",
            $data['email']
        );

        self::createNotification($data,
            'order confirmed',
            "Order Confirmed 🎉 | {$data['shop_name']}",
            $html,
            $res
        );
    }

    public static function sendOrderCancelledMail($data)
    {
        $html = "
        <p>Hi {$data['customer_name']},</p>

        <p>As requested, your order <strong>#{$data['order_id']}</strong> has been cancelled.</p>

        <p>
        Refund Status:<br>
        If you paid online, your refund will be initiated within 5-7 business days to your original payment method.
        </p>

        <p>
        If this cancellation was an error, you can quickly re-order the items on our website <a href='{$data['website']}'>Visit Website</a>.
        </p>

        <p>We hope to serve you again soon!
        </p>
        <p>for more : contact us on {$data['mobile']}</p>
        ";

        $res = self::sendMail(
            ['name' => $data['customer_name'], 'message' => $html],
            "Order Cancelled: #{$data['order_id']}",
            $data['email']
        );

        self::createNotification($data,
            'order cancelled',
            "Order Cancelled: #{$data['order_id']}",
            $html,
            $res
        );

    }

    public static function sendOrderCollectedMail($data)
    {
        $html = "
        <p>Hi {$data['customer_name']},</p>

        <p>Thank you for choosing {$data['shop_name']} as your shopping destination today. We hope your pickup experience with us was smooth and professional.</p>

        <p><strong>Summary of collected items:</strong><br>{$data['items']}</p>

        <p>
        Your feedback matters: Please take a moment to rate the store and the product on our website. It helps other local shoppers!

        </p>

        <p>Support: {$data['mobile']}</p>
        ";

        $res = self::sendMail(
            ['name' => $data['customer_name'], 'message' => $html],
            'Order Collected! Enjoy your purchase 🎁',
            $data['email']
        );

        self::createNotification($data,
            'order '.$data['status'],
            'Order Collected! Enjoy your purchase 🎁',
            $html,
            $res
        );

    }

    public static function sendAddressUpdatedMail($data)
    {
        $html = "
        <p>Dear {$data['customer_name']},</p>
    
        <p>This is a confirmation that the contact/billing address on your <strong>{$data['shop_name']}</strong> account was recently updated.</p>
        <p><strong>Note:</strong> As we are a takeaway platform, please ensure your contact number is always correct so merchants can reach you regarding your pickups.</p>
    
        <p>
        Wasn't you? If you did not make this change, please contact us immediately at  {$data['mobile']}.
        </p>
        ";

        $res = self::sendQueueMail(
            ['name' => $data['customer_name'], 'message' => $html],
            'Security Alert: Your Account Details Updated',
            $data['email']
        );

        self::createNotification($data,
            'customer account details updated',
            'Security Alert: Your Account Details Updated',
            $html,
            $res
        );

    }

    public static function sendProductReviewMail($data)
    {
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
        <meta charset="UTF-8">
        <title>We value your feedback</title>
        </head>
        <body style="margin:0; padding:0; background:#f4f6f8; font-family:Arial, Helvetica, sans-serif;">
        <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
        <td align="center" style="padding:20px 10px;">
        
        <table cellpadding="0" cellspacing="0" style="width:100%; background:#ffffff; border-radius:8px; overflow:hidden;">
        
        <!-- Header -->
        <tr>
        <td style="background:#263e9e; padding:20px; text-align:center;">
        <h2 style="color:#ffffff; margin:0;">We value your feedback ⭐</h2>
        <p style="color:#e6e9ff; margin:5px 0 0;">
        
        </p>
        </td>
        </tr>
        
        <!-- Body -->
        <tr>
        <td style="padding:25px;">
        <p style="color:#333;">Dear <strong>'.$data['customer_name'].'</strong>,</p>
        
        <p style="color:#555; font-size:14px; line-height:1.6;">
        Thank you for sharing your experience with
        <strong>'.$data['product_name'].'</strong>.
        </p>
        
        <p style="color:#555; font-size:14px; line-height:1.6;">
        Local businesses thrive on honest feedback. Your review helps the community know which local gems to visit next. Your review is now live on <a href='.$data['website'].'>Visit Website</a>.
            </p> 
        </p>
        
        
        <p style="margin-top:25px;">
        Stay awesome,<br>
        <strong>Team '.$data['shop_name'].'</strong>
        </p>
        </td>
        </tr>
        
        
        
        </table>
        
        </td>
        </tr>
        </table>
        </body>
        </html>
        ';

        $res = self::sendMail(
            [
                'name' => $data['customer_name'],
                'message' => $html,
            ],
            'We value your feedback! ⭐',
            $data['email']
        );

        self::createNotification($data,
            'product review',
            'We value your feedback! ⭐',
            $html,
            $res
        );
    }

    /*************************** Store Login Welcome ***************************/
    public static function sendWelcomeMail($data)
    {
        $html = "
        <p>Hi {$data['customer_name']},</p>
    
        <p>Welcome to <strong>{$data['shop_name']}</strong>! We are thrilled to have you join our community of smart local shoppers.
        </p>
    
        <p>Our mission is to bring your favorite neighborhood stores to your fingertips. Now, you can browse products, check prices, and place orders from local shops without leaving your home.
        </p>

        <p>Real-time Updates: Get notified exactly when your order is ready for pickup.</p>
    
        <p>Zero Waiting: Order online and your takeaway will be ready when you arrive.</p>
        <p>Support Local: Help your neighborhood businesses grow while enjoying the convenience of digital shopping.</p>

        <p>Real-time Updates: Get notified exactly when your order is ready for pickup.</p>
    
        <p>How to get started:</p>
        <p>Browse:<a href='{$data['website']}'>Visit</a> and discover items you want to purchase.</p>
        <p>Order: Add items to your cart and choose your preferred payment method.</p>

        <p>Pickup: Head to the store, share your Order ID, and collect your items!</p>
    
        <p>If you have any questions or need help with your first order, our team is just a call away at  {$data['mobile']}</p>

        <p>Happy Shopping!</p>

        <p>Warm regards, The <strong>{$data['shop_name']}</strong> Team <a href='{$data['website']}'>Visit</a> | {$data['mobile']} </p>";

        $res = self::sendMail(
            ['name' => $data['customer_name'], 'message' => $html],
            "Welcome to {$data['shop_name']} – Skip the Queue, Shop Local!",
            $data['email']
        );

        self::createNotification($data,
            'welcome login',
            "Welcome to {$data['shop_name']} – Skip the Queue, Shop Local!",
            $html,
            $res
        );

    }

    /*************************** Expire Plan Soon ***************************/
    public static function sendStoreExpirePlanSoonMail($data)
    {
        $html = "
        <p>Dear {$data['customer_name']},</p>
        <p>Your current <strong>{$data['plan_name']}</strong> for your digital store is expiring on date <strong>{$data['plan_end_date']}</strong> days.
        </p>    
        <p>To avoid any interruption in receiving orders and to keep your website live for your customers, please renew your plan.
        </p>
         <p><strong>Renew Now: </strong><a href='{$data['website']}'>Click Here</a></strong> ? </p>

        <p>If you need any assistance or have questions regarding renewal, our support team is here to help.</p>

        <p><strong>**Support:** +91 8889620202</strong></p>

        <p>Thank you for choosing Chalo Online. We look forward to continuing to support your business.</p>

        <p>Best regards,</>
        <p><strong>Team Chalo Online</strong></p>";

        $res = self::sendMail(
            ['name' => $data['customer_name'], 'message' => $html],
            'URGENT: Your Chalo Online Plan is expiring soon',
            $data['email']
        );

        self::createNotification($data,
            'expire plan soon',
            'URGENT: Your Chalo Online Plan is expiring soon',
            $html,
            $res
        );

    }

    /*************************** Expired Plan ***************************/
    public static function sendStoreExpiredPlanMail($data)
    {
        $html = "<p>Dear {$data['customer_name']},</p>

        </p>We would like to inform you that your <strong>{$data['plan_name']}</strong> for your digital store has <strong>{$data['plan_end_date']}</strong>.</p>

        <p>As a result, your website may no longer be live and you may not be receiving customer orders. To restore uninterrupted service and keep your store accessible to your customers, please renew your plan immediately.</p>

        <p><strong>Renew Now: </strong><a href='{$data['website']}'>Click Here</a></strong> ? </p>

        <p>If you need any assistance or have questions regarding renewal, our support team is here to help.</p>

        <p><strong>**Support:** +91 8889620202</strong></p>

        <p>Thank you for choosing Chalo Online. We look forward to continuing to support your business.</p>

        <p>Best regards,</>
        <p><strong>Team Chalo Online</strong></p>";

        $res = self::sendMail(
            ['name' => $data['customer_name'], 'message' => $html],
            'URGENT: Your Chalo Online Plan Has Expired',
            $data['email']
        );

        self::createNotification($data,
            'expired plan',
            'URGENT: Your Chalo Online Plan Has Expired',
            $html,
            $res
        );

    }

    // For Shopping website for Admin
    public static function sendDailyAdminReport($data)
    {
        $html = "
        <p>Dear Partner,</p>
        <p>Here is your store performance summary for your digital store for today <strong>{$data['date']}</strong> :</p>
        <p> *Today's Count</p>
        <ul>
            <li>🧑 New Registered Users: <strong>{$data['users']}</strong></li>
            <li>🛒 Orders Received: <strong>{$data['orders']}</strong></li>
            <li>❌ Canceled Orders: <strong>{$data['cancelled']}</strong></li>
            <li>👀 Website Visitors: <strong>{$data['visitors']}</strong></li>
            <li>⭐ New Reviews: <strong>{$data['reviews']}</strong></li>
        </ul>

        <p>Success comes with consistency! Keep your inventory updated to ensure a smooth takeaway experience for your customers.
        </p>
         <p>Regards, <strong>CHALO ONLINE</strong> .</p>
        <p>Support: {$data['mobile']}</p>";

        $res = self::sendMail(
            ['name' => $data['customer_name'], 'message' => $html],
            "Your Daily Business Summary {$data['date']} | Chalo Online",
            $data['email']
        );
        // ADMIN PANEL NOTIFICATION
        self::createNotification(
            $data,
            'performance summary',
            "Your Daily Business Summary<strong>{$data['date']}</strong>| Chalo Online",
            $html,
            $res
        );

    }

    // Store "Go Live" Announcement (with Credentials)
    public static function sendStoreLiveMail($data)
    {
        $html = "
        <p>Congratulations <strong>{$data['name']}</strong>! </p>

        <p>Your digital store is officially live and ready to accept takeaway orders. Customers can now browse your products at
        <a href='{$data['store_url']}'>link</a></p>

        <p>
            <p>Your Login Credentials:</p>
            <strong>Admin Dashboard:</strong> <a href='{$data['dashboard_url']}'>link</a><br>
            <strong>Login ID:</strong> {$data['email']}<br>
            <strong>Temporary Password:</strong> {$data['password']}
        </p>

        <p>Please change your password immediately after your first login.</p>
        <p>Need help setting up?</p>
        <p>Call our technical team at  +91 8889620202</p>
        ";

        $res = self::sendMail(
            ['name' => $data['name'], 'message' => $html],
            'Your Store is LIVE! 🚀  Access your store website  Dashboard',
            $data['email']
        );

        self::createNotification($data,
            'store live',
            'Your Store is LIVE! 🚀  Access your store website  Dashboard',
            $html,
            $res
        );
    }

    // Data/Report Export Notification (with Excel Attachment)

    public static function sendExportNotification($data)
    {
        $html = "
         <p>Dear {$data['name']},</p>
     
         <p>
         As requested from your Chalo Online Admin Panel, your data export has been processed successfully.
         </p>
     
         <p>
         Please find the Excel (.xlsx) file attached to this email containing the requested details.
         </p>
     
         <p><strong>Export Details:</strong></p>
         <p>
             Report Type: {$data['report']}<br>
             Exported On: {$data['datetime']}<br>
             File Format: Excel (.xlsx)
         </p>
     
         <p style='color:red'>
         Important Security Notice: Data exports contain sensitive business information. If you did not request this export, it may indicate unauthorized access to your admin account. 
         Please secure your account immediately by changing your password or contact our support team at +91 8889620202.

         </p>
     
         <p>Best regards,<br>
         The Chalo Online Team | +91 8889620202
         </p>
         ";

        $res = self::sendMail(
            ['name' => $data['name'], 'message' => $html],
            "Export Successful: : Your {$data['report']} is attached 📊",
            $data['email']
        );

        // ADMIN PANEL NOTIFICATION
        self::createNotification(
            $data,
            'report_export',
            "Export Successful: {$data['report']}",
            $html,
            $res
        );
    }

    // Coupons/Offers Expiry Reminder
    public static function sendCouponExpiryMail($data)
    {
        $html = "
        <p>Dear Partner,</p>

        <p>This is a reminder that your current promotional offer/coupon  <strong>{$data['offer']}</strong>  is set to expire on <strong>{$data['expiry']}</strong>.</p>

        <p>Once expired, customers will no longer be able to apply this discount.
        If you wish to extend the offer/coupon or create a new one to keep your sales momentum going, please log in to your dashboard.
        </p>

        <p><strong>**Support:** +91 8889620202</strong></p>

        <p>Thank you for choosing Chalo Online. We look forward to continuing to support your business.</p>

        <p>Best regards,</>
        <p><strong>Team Chalo Online</strong></p>";

        $res = self::sendMail(
            ['name' => 'Partner', 'message' => $html],
            'Action Required:Your Offer/Coupon is expiring soon!⏳',
            $data['email']
        );

        self::createNotification($data,
            'expired offer/coupon',
            'Action Required:Your Offer/Coupon is expiring soon!',
            $html,
            $res
        );
    }

    /*************************** Global Offer Sent Notification***************************/
    public static function sendGlobalOfferMail($data)
    {
        $html = "
     <p>Great news!</p>
     <p>Your offer <strong>{$data['offer']}</strong> has been successfully broadcasted to all your registered customers via [Email/SMS/Notification].</p> 
     
     <p>We’ve sent this to <strong>{$data['count']}</strong> users. Keep your staff ready for an increase in takeaway orders!</p>";

        $res = self::sendQueueMail(
            ['name' => 'Admin', 'message' => $html],
            'Success! Your Offer has been sent to all customers 📢',
            $data['email']
        );

        self::createNotification($data,
            'offer sent',
            'Success! Your Offer has been sent to all customers 📢',
            $html,
            $res
        );
    }

    /*************************** 7-Day Free Trial Ending Reminder***************************/
    public static function sendTrialEndingMail($data)
    {
        $html = "
     <p>Hi {$data['name']},</p>

     <p>We hope you enjoyed the first 5 days of your Chalo Online experience! Your 7-day free trial is coming to an end on  <strong>{$data['end_date']}</strong>.</p>
     <p>To ensure your store stays online and you don't lose the data of your registered customers, please select a permanent plan today.</p>
     <p>Complete Onboarding:<strong><a href='{$data['pricing_url']}'>View Plans</a></strong> Questions? Give us a call at +91 8889620202. We are here to help you transition smoothly.</p>";

        $res = self::sendMail(
            ['name' => $data['name'], 'message' => $html],
            ' Your Free Trial ends in 48 Hours – Don t lose your digital store!',
            $data['email']
        );

        self::createNotification(
            $data,
            'trial ending',
            'Your Free Trial ends in 48 Hours',
            $html,
            $res
        );
    }

    public static function planUpgradeMail($data)
    {
        $html = "
            <p>Hello {$data['name']},</p>
            <p>Your request to change your subscription has been processed successfully.</p>
            <p>New Plan: {$data['plan_name']}</p>
            <p>Status: {$data['status']}</p>
            <p>Effective From: {$data['effective_date']}</p>
            <p>You can now access the features included in this plan via your admin dashboard. Thank you for growing with us!
            </p>
            <p>Want to know more +91 8889620202</p>
            
            <p>Best regards,</>
            <p><strong>Team Chalo Online</strong></p>";

        $res = self::sendMail(
            ['name' => $data['name'], 'message' => $html],
            ' Subscription Updated: Your New Plan Details',
            $data['email']
        );

        self::createNotification($data,
            'update plan',
            '  Subscription Updated: Your New Plan Details',
            $html,
            $res
        );
    }


     public static function sendCustomEmailToTenants($stores, $title, $message, $sendType)
    {
                    $html = "
                        <p style='font-size:15px; color:#555;'>{$message}</p>
                        <p style='font-size:15px; color:#555; margin-top:15px;'>
                            If you have any questions or need assistance, please feel free to reply to this email.
                        </p>
                        
                        <p style='margin-top:20px; font-size:14px; color:#777;'>
                            Regards,<br>
                            <strong>Chalo Online</strong>
                        </p>
                    ";

                    // 1️ EMAIL SAB KO JAYEGA (single / all dono me)
                    foreach ($stores as $store) {
                        self::sendMail(
                            [
                                'name' => $store['name'],
                                'message' => $html,
                            ],
                            $title,
                            $store['email']
                        );
                    }

                    // 2️ DATABASE ENTRY LOGIC
                    if ($sendType === 'single') {

                        //  MULTIPLE ROWS
                        foreach ($stores as $store) {
                            EcomTenantNotificationHistory::create([
                                'tenant_id' => $store['id'],
                                'type'      => 'single',
                                'name'      => $store['name'],
                                'email'     => $store['email'],
                                'title'     => $title,
                                'body'      => $html,
                                'status'    => 'sent',
                            ]);
                        }

                    } else {

                        //ONLY ONE ROW FOR ALL TENANTS
                        EcomTenantNotificationHistory::create([
                            'tenant_id' => null,
                            'type'      => 'all',
                            'name'      => 'All Tenants',
                            'email'     => null,
                            'title'     => $title,
                            'body'      => $html,
                            'status'    => 'sent',
                        ]);
                    }
                    
    }



    /*************************** Send Mail ***************************/
    public static function sendMail($data, $subject, $email = 'support@chaloonline.in')
    {
        try {
            // Mail::to($email)->queue(new TestMail($data, $subject));
            Mail::to($email)->send(new TestMail($data, $subject));
            Log::info('Mail sent successfully', [
                'email' => $email,
                'subject' => $subject,
            ]);

            return [
                'status' => 'sent',
                'message' => 'Mail added to queue successfully',
            ];

        } catch (\Throwable $e) {
            Log::error('Mail sending failed', [
                'email' => $email,
                'subject' => $subject,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return [
                'status' => 'failed',
                'message' => $e->getMessage(),
            ];
        }
    }

    public static function sendQueueMail($data, $subject, $email = 'support@chaloonline.in')
    {
        try {
            Mail::to($email)->queue(new TestMail($data, $subject));
            Log::info('Mail sent successfully', [
                'email' => $email,
                'subject' => $subject,
            ]);

            return [
                'status' => 'sent',
                'message' => 'Mail added to queue successfully',
            ];

        } catch (\Throwable $e) {
            Log::error('Mail sending failed', [
                'email' => $email,
                'subject' => $subject,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return [
                'status' => 'failed',
                'message' => $e->getMessage(),
            ];
        }
    }

    public static function createNotification($data,
        $notification_type,
        $title,
        $html,
        $res)
    {
        if (! empty($data['notification_type_id'])) {

            $createData = [
                'tenant_id' => $data['tenant_id'] ?? null,
                'customer_id' => $data['customer_id'] ?? null,
                'notification_type_id' => $data['notification_type_id'],
                'notification_type' => $notification_type,
                'send_to' => $data['email'] ?? null,
                'type' => 'EMAIL',
                'title' => $title,
                'body' => $html,
                'status' => $res['status'] ?? null,
            ];

            EcomNotificationHistory::create($createData);

            if (($res['status'] ?? null) === 'sent') {
                $notification_type='email';

                $lastEntry = self::getLastBillingByType(
                    $data['tenant_id'],
                    strtolower($notification_type)
                );

                if ($lastEntry) {
                    $lastEntry->decrement(strtolower($notification_type), 1);
                }
            }
        }
    }


    public static function getLastBillingByType(int $tenantId, string $type)
    {
        if (!in_array($type, ['email', 'sms', 'whatsapp'])) {
            return null;
        }

        return EcomBilling::where('tenant_id', $tenantId)
            ->where($type, '>', 0)
            ->where('payment_status', 'paid')
            ->whereDate('plan_end_date', '>=', now()->toDateString())
            ->orderBy('id', 'desc')
            ->first();
    }

    public static function getBillingCountByType($tenantId,$type)
    {
        // valid type check
        if (!in_array($type, ['email', 'sms', 'whatsapp'])) {
            return 0;
        }

        $today = now()->toDateString();

        return EcomBilling::where('tenant_id', $tenantId)
            ->where($type, '>', 0)
            ->where('payment_status', 'paid')
            ->whereDate('plan_end_date', '>=', $today)
            ->orderBy('id', 'desc')
            ->value($type) ?? 0;  // last entry ka value return, 0 agar null
    }

    /******************** END ********************/ 
}
