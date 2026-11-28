<?php

namespace App;

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

class Mailer
{
    private string $host;
    private int $port;
    private string $password;
    private string $fromEmail;
    private string $fromName;

    public function __construct()
    {
        // Pull from environment variables, falling back to direct values for local testing
        $this->host      = $_ENV["SMTP_HOST"] ?? "smtp.gmail.com";
        $this->port      = (int) ($_ENV["SMTP_PORT"] ?? 587);
        $this->password  = "krdh cryi zzsw tvcd";
        $this->fromEmail = "knezboki.19@gmail.com";
        $this->fromName  = "Cera";
    }

    /**
     * Configures a fresh PHPMailer instance with Cera's SMTP settings.
     */
    private function createInstance(): PHPMailer
    {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = $this->host;
        $mail->SMTPAuth   = true;
        $mail->Username   = $this->fromEmail;
        $mail->Password   = $this->password;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $this->port;
        $mail->CharSet    = "UTF-8";

        $mail->setFrom($this->fromEmail, $this->fromName);

        return $mail;
    }

    /**
     * Wraps body content in Cera's consistent table-based HTML email shell.
     */
    private function wrapHtmlLayout(string $heading, string $innerHtml): string
    {
        $safeHeading = htmlspecialchars($heading, ENT_QUOTES, "UTF-8");

        return "
            <table role=\"presentation\" width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" style=\"font-family: Georgia, 'Times New Roman', serif; color: #2f2a26; background-color: #faf8f5; padding: 24px;\">
                <tr>
                    <td align=\"center\">
                        <table role=\"presentation\" width=\"540\" cellpadding=\"0\" cellspacing=\"0\" style=\"background-color: #ffffff; border: 1px solid #eae3da; border-radius: 8px; padding: 32px; text-align: left;\">
                            <tr>
                                <td>
                                    <p style=\"margin: 0 0 16px; font-size: 13px; letter-spacing: 2px; text-transform: uppercase; color: #8c7a6b;\">Cera</p>
                                    <h1 style=\"margin: 0 0 16px; font-size: 22px; font-weight: normal; color: #2f2a26;\">$safeHeading</h1>
                                    $innerHtml
                                    <hr style=\"border: none; border-top: 1px solid #eee8e0; margin: 24px 0;\">
                                    <p style=\"margin: 0; font-family: Arial, sans-serif; font-size: 14px; line-height: 1.6; color: #4a433d;\">
                                        Warmly,<br>
                                        <strong>The Cera Team</strong>
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        ";
    }

    /**
     * Core send method used by all specific email templates.
     */
    public function send(string $toEmail, string $toName, string $subject, string $htmlBody, string $altBody): bool
    {
        try {
            $mail = $this->createInstance();
            $mail->addAddress($toEmail, $toName);

            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $htmlBody;
            $mail->AltBody = $altBody;

            return $mail->send();
        } catch (Exception $e) {
            error_log("Cera Mailer Error [{$toEmail}]: " . $e->getMessage());
            return false;
        }
    }

    public function sendActivationEmail(string $toEmail, string $firstName, string $lastName, string $activationUrl): bool
{
    $fullName = trim($firstName . " " . $lastName);
    $subject  = "Activate Your Cera Account";
    $safeName = htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8');

    $innerHtml = "
        <p style=\"margin: 0 0 16px; font-family: Arial, sans-serif; font-size: 15px; line-height: 1.6; color: #4a433d;\">
            Hi {$safeName}, thank you for signing up for Cera! Before we get started, please confirm your email address to activate your account.
        </p>
        <p style=\"margin: 0 0 24px; text-align: center;\">
            <a href=\"{$activationUrl}\" style=\"display: inline-block; padding: 12px 24px; background-color: #2c2623; color: #ffffff; text-decoration: none; font-family: Arial, sans-serif; font-size: 14px; font-weight: bold; border-radius: 4px;\">
                Activate Account
            </a>
        </p>
        <p style=\"margin: 0 0 16px; font-family: Arial, sans-serif; font-size: 13px; line-height: 1.5; color: #7a7067; word-break: break-all;\">
            If the button above doesn’t work, copy and paste this link into your browser:<br>
            <a href=\"{$activationUrl}\" style=\"color: #4a433d;\">{$activationUrl}</a>
        </p>
        <p style=\"margin: 0; font-family: Arial, sans-serif; font-size: 13px; line-height: 1.5; color: #7a7067;\">
            If you didn’t create a Cera account, feel free to ignore this email—your account will not be activated.
        </p>
    ";

    $htmlBody = $this->wrapHtmlLayout("Activate Your Cera Account", $innerHtml);

    $altBody = <<<TEXT
CERA
------------------------------------------------------------

Hi $fullName,

Thank you for signing up with Cera! Please activate your account
by visiting the link below:

$activationUrl

------------------------------------------------------------

Didn't sign up for Cera?
No worries—just ignore this email and no account will be
activated.

Warmly,
The Cera Team
TEXT;

        return $this->send($toEmail, $fullName, $subject, $htmlBody, $altBody);
    }

    /**
     * Sends the warm welcome email after a user signs up.
     */
    public function sendWelcomeEmail(string $toEmail, string $firstName, string $lastName): bool
    {
        $fullName = trim($firstName . " " . $lastName);
        $subject  = "Welcome to Cera!";

        $innerHtml = "
            <p style=\"margin: 0 0 16px; font-family: Arial, sans-serif; font-size: 15px; line-height: 1.6; color: #4a433d;\">
                Thank you for signing up! We’re so glad you’re here and can’t wait to share our seasonal candle drops with you.
            </p>
            <p style=\"margin: 0 0 16px; font-family: Arial, sans-serif; font-size: 15px; line-height: 1.6; color: #4a433d;\">
                Your account is all set and ready whenever you want to browse our latest scents or manage your orders.
            </p>
            <p style=\"margin: 0; font-family: Arial, sans-serif; font-size: 13px; line-height: 1.5; color: #7a7067;\">
                If you didn’t create a Cera account, feel free to ignore this message—someone likely entered your email by accident.
            </p>
        ";

        $htmlBody = $this->wrapHtmlLayout("Welcome to Cera, $fullName", $innerHtml);

        $altBody = <<<TEXT
CERA
------------------------------------------------------------

Hi $fullName,

Thank you for signing up with Cera! We're so glad you're here
and can't wait to share our seasonal candle drops with you.

Your account is all set and ready whenever you want to browse
our latest scents or manage your orders.

------------------------------------------------------------

Didn't sign up for Cera?
No worries—just ignore this email. Someone likely typed their
email address by mistake.

Warmly,
The Cera Team
TEXT;

        return $this->send($toEmail, $fullName, $subject, $htmlBody, $altBody);
    }

    /**
     * Sends an itemized order confirmation email.
     *
     * @param array<int, array{name: string, qty: int, price: float}> $items
     */
    public function sendOrderConfirmation(
        string $toEmail,
        string $fullName,
        string $orderNumber,
        array $items,
        float $total,
        string $shippingAddress
    ): bool {
        $safeOrder   = htmlspecialchars($orderNumber, ENT_QUOTES, "UTF-8");
        $safeAddress = nl2br(htmlspecialchars($shippingAddress, ENT_QUOTES, "UTF-8"));
        $subject     = "Your Cera Order #$orderNumber is confirmed";

        // Build HTML item rows & plain-text item lines simultaneously
        $htmlRows  = "";
        $plainRows = "";

        foreach ($items as $item) {
            $itemName  = $item["name"];
            $qty       = (int) $item["qty"];
            $lineTotal = number_format((float) $item["price"] * $qty, 2);

            $safeItemName = htmlspecialchars($itemName, ENT_QUOTES, "UTF-8");

            $htmlRows .= "
                <tr>
                    <td style=\"padding: 8px 0; border-bottom: 1px solid #f0ebe4; font-family: Arial, sans-serif; font-size: 14px; color: #4a433d;\">
                        {$safeItemName} &times; {$qty}
                    </td>
                    <td align=\"right\" style=\"padding: 8px 0; border-bottom: 1px solid #f0ebe4; font-family: Arial, sans-serif; font-size: 14px; color: #2f2a26;\">
                        \${$lineTotal}
                    </td>
                </tr>
            ";

            $plainRows .= sprintf("- %s (x%d): $%s\n", $itemName, $qty, $lineTotal);
        }

        $formattedTotal = number_format($total, 2);

        $innerHtml = "
            <p style=\"margin: 0 0 16px; font-family: Arial, sans-serif; font-size: 15px; line-height: 1.6; color: #4a433d;\">
                Thank you for your order, " . htmlspecialchars($fullName, ENT_QUOTES, "UTF-8") . "! We’re preparing your candles with care and will let you know as soon as they ship.
            </p>
            <p style=\"margin: 0 0 12px; font-family: Arial, sans-serif; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; color: #8c7a6b;\">
                Order #$safeOrder
            </p>
            <table role=\"presentation\" width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" style=\"margin-bottom: 16px;\">
                $htmlRows
                <tr>
                    <td style=\"padding: 12px 0 0; font-family: Arial, sans-serif; font-size: 15px; font-weight: bold; color: #2f2a26;\">Total</td>
                    <td align=\"right\" style=\"padding: 12px 0 0; font-family: Arial, sans-serif; font-size: 15px; font-weight: bold; color: #2f2a26;\">\${$formattedTotal}</td>
                </tr>
            </table>
            <p style=\"margin: 16px 0 0; font-family: Arial, sans-serif; font-size: 13px; line-height: 1.5; color: #7a7067;\">
                <strong>Shipping to:</strong><br>$safeAddress
            </p>
        ";

        $htmlBody = $this->wrapHtmlLayout("Order Confirmed (#$orderNumber)", $innerHtml);

        $altBody = <<<TEXT
CERA — ORDER #$orderNumber
------------------------------------------------------------

Hi $fullName,

Thank you for your order! We're preparing your candles with
care and will let you know as soon as they ship.

ORDER SUMMARY:
$plainRows
Total: \$$formattedTotal

SHIPPING TO:
$shippingAddress

------------------------------------------------------------

Warmly,
The Cera Team
TEXT;

        return $this->send($toEmail, $fullName, $subject, $htmlBody, $altBody);
    }
}