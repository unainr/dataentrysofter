<?php

namespace App\Services;

class HblKonnectService
{
    protected $username;
    protected $password;
    protected $baseUrl;
    protected $gpUsername;
    protected $gpPassword;
    protected $gpBaseUrl;

    public function __construct()
    {
        $this->username = env('HBL_KONNECT_API_USERNAME', 'kravemart');
        $this->password = env('HBL_KONNECT_API_PASSWORD', '3SDoJPYYKLzdTS9XiH3pR');
        $this->baseUrl = env('HBL_KONNECT_API_BASE_URL', 'https://rms.kravemart.com/api/hbl-konnect/');
        $this->gpUsername = 'kravemart';
        $this->gpPassword = 'DMzRc4CoLH1l8GH';
        $this->gpBaseUrl = 'https://rms.kravemart.com/api/gp/';
    }

    private function sendRequest($url, $data, $username, $password)
    {
        // Log the request for debugging
        \Log::info('HBL API Request:', [
            'url' => $url,
            'data' => $data,
            'username' => $username
        ]);

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error_msg = null;

        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
        }

        curl_close($ch);

        // Log the response
        \Log::info('HBL API Response:', [
            'http_code' => $httpCode,
            'response' => $response,
            'error' => $error_msg
        ]);

        if (isset($error_msg)) {
            return ['error' => 'cURL error: ' . $error_msg];
        }

        if ($httpCode == 200) {
            $decodedResponse = json_decode($response, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $decodedResponse;
            } else {
                return ['error' => 'Invalid JSON response: ' . $response];
            }
        } else {
            return ['error' => 'Request failed with status code ' . $httpCode . '. Response: ' . $response];
        }
    }

    public function makePayment($riderId, $transactionId, $amount)
    {
        $url = $this->gpBaseUrl . 'payment';
        
        // Ensure amount is passed exactly as provided by user
        $exactAmount = floatval($amount);
        
        $data = [
            'rider_id' => $riderId,
            'transaction_id' => $transactionId,
            'amount' => $exactAmount,  // Use exact amount without any modifications
        ];

        // Log the exact amount being sent to API
        \Log::info('Making payment with exact amount:', [
            'rider_id' => $riderId,
            'transaction_id' => $transactionId,
            'exact_amount' => $exactAmount,
            'original_amount' => $amount
        ]);

        return $this->sendRequest($url, $data, $this->gpUsername, $this->gpPassword);
    }

    public function inquireBill($riderId)
    {
        $url = $this->baseUrl . 'inquiry';
        $data = [
            'rider_id' => $riderId,
        ];

        return $this->sendRequest($url, $data, $this->username, $this->password);
    }

    public function fetchRiderDetails($riderId)
    {
        // Since inquiry endpoint gives us rider details, we'll use that
        return $this->inquireBill($riderId);
    }

    /**
     * Test the exact endpoint that works in Postman
     */
    public function testInquiryEndpoint($riderId)
    {
        return $this->inquireBill($riderId);
    }
}
