<?php

namespace App\RentApi\Utils;

class RentalApiHelper
{
    private $curl;
    private $rapidApiKey;
    private $rapidApiHost;

    public function __construct()
    {
        $this->rapidApiKey = env('RAPID_API_KEY');
        $this->rapidApiHost = env('RAPID_API_HOST');
    }

    // ========================
    // CURL COMMON METHODS
    // ========================

    public function setInit($url)
    {
        $this->curl = curl_init($url);
        curl_setopt($this->curl, CURLOPT_RETURNTRANSFER, true);
    }

    public function setHeader($headers = [])
    {
        curl_setopt($this->curl, CURLOPT_HTTPHEADER, $headers);
    }

    public function setPost($data = [])
    {
        curl_setopt($this->curl, CURLOPT_POST, true);
        curl_setopt($this->curl, CURLOPT_POSTFIELDS, $data);
    }

    public function setJsonPost($data = [])
    {
        curl_setopt($this->curl, CURLOPT_POST, true);
        curl_setopt($this->curl, CURLOPT_POSTFIELDS, json_encode($data));
    }

    public function setTimeout($seconds = 30)
    {
        curl_setopt($this->curl, CURLOPT_TIMEOUT, $seconds);
    }

    public function setSSL($flag = false)
    {
        curl_setopt($this->curl, CURLOPT_SSL_VERIFYHOST, $flag ? 2 : 0);
        curl_setopt($this->curl, CURLOPT_SSL_VERIFYPEER, $flag);
    }

    public function execute()
    {
        $response = curl_exec($this->curl);
        $error = curl_error($this->curl);
        $httpCode = curl_getinfo($this->curl, CURLINFO_HTTP_CODE);

        curl_close($this->curl);

        return [
            'response' => $response,
            'error'    => $error,
            'status'   => $httpCode
        ];
    }

    // ======================================
    // Car Search
    // ======================================

    public function searchCars(
        $pickUpId,
        $pickUpDate,
        $pickUpTime,
        $dropOffDate,
        $dropOffTime,
        $dropOffId = '',
        $sortBy = 'recommended',
        $driverAge = 0,
        $carType = '',
        $supplier = '',
        $transmission = '',
        $units = 'metric',
        $languageCode = 'en-us',
        $currencyCode = 'USD',
        $countryFlag = 'us'
    ) {

        if (empty($this->rapidApiKey)) {
            return ['error' => 'Rapid API Key not configured'];
        }

        $url = "https://booking-com18.p.rapidapi.com/car/search";

        $query = [
            'pickUpId'     => $pickUpId,
            'pickUpDate'   => $pickUpDate,
            'pickUpTime'   => $pickUpTime,
            'dropOffDate'  => $dropOffDate,
            'dropOffTime'  => $dropOffTime,
            'sortBy'       => $sortBy,
            'driverAge'    => $driverAge,
            'units'        => $units,
            'languageCode' => $languageCode,
            'currencyCode' => $currencyCode,
            'countryFlag'  => $countryFlag
        ];

        if (!empty($dropOffId)) {
            $query['dropOffId'] = $dropOffId;
        }

        if (!empty($carType)) {
            $query['carType'] = $carType;
        }

        if (!empty($supplier)) {
            $query['supplier'] = $supplier;
        }

        if (!empty($transmission)) {
            $query['transmission'] = $transmission;
        }

        $url .= '?' . http_build_query($query);

        $this->setInit($url);

        $this->setHeader([
            "X-RapidAPI-Key: {$this->rapidApiKey}",
            "X-RapidAPI-Host: {$this->rapidApiHost}",
            "Accept: application/json"
        ]);

        $this->setSSL(false);
        $this->setTimeout(30);

        $result = $this->execute();

        if ($result['status'] != 200) {
            return [
                'error'   => 'Car Search API Error',
                'status'  => $result['status'],
                'details' => $result['response']
            ];
        }

        return json_decode($result['response'], true);
    }

    // ======================================
    // Auto Complete
    // ======================================

    public function autoComplete(
        $query,
        $languageCode = 'en-us',
        $countryFlag = 'us'
    ) {

        if (empty($this->rapidApiKey)) {
            return ['error' => 'Rapid API Key not configured'];
        }

        $url = "https://booking-com18.p.rapidapi.com/car/auto-complete";

        $params = [
            'query'        => $query,
            'languageCode' => $languageCode,
            'countryFlag'  => $countryFlag
        ];

        $url .= '?' . http_build_query($params);

        $this->setInit($url);

        $this->setHeader([
            "X-RapidAPI-Key: {$this->rapidApiKey}",
            "X-RapidAPI-Host: {$this->rapidApiHost}",
            "Accept: application/json"
        ]);

        $this->setSSL(false);
        $this->setTimeout(30);

        $result = $this->execute();

        if ($result['status'] != 200) {
            return [
                'error'   => 'Car Auto Complete API Error',
                'status'  => $result['status'],
                'details' => $result['response']
            ];
        }

        return json_decode($result['response'], true);
    }
}