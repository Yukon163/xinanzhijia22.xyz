<?php
class api
{
    public static function send()
    {
        $i=0;
        $result=array();
        while($i<3) {
            $res = self::send_curl("https://api.vvhan.com/api/en?type=sj", 'GET', null);
            $data = json_decode($res, true);
            array_push($result, $data['data']['en']);
            $i++;
        }
        return $result;
    }
    public static function send_curl($API_URL, $type, $get_post_data)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $API_URL);
        curl_setopt($ch, CURLOPT_REFERER, $API_URL);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        $resdata = curl_exec($ch);
        curl_close($ch);
        return $resdata;
    }
}

