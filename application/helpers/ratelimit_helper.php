<?php

if(!function_exists('limitRequests')) {

    //limit for IP to 100 requests per 5 min
    function limitRequests($ip, $max_requests = 1, $sec = 10){
        return true;//no need to validate rate-limit via thse function @kiran@04122024
        $CI =& get_instance();

        $CI->load->driver('cache', array('adapter'=>'file'));

        $cache_key = $ip . "_key";
        $cache_remain_time = $ip . "_tmp";

        $current_time = date("Y-m-d H:i:s");

        //if first request
        if ($CI->cache->get($cache_key) === false){

            $current_time_plus = date("Y-m-d H:i:s", strtotime("+".$sec." seconds"));

            $CI->cache->save($cache_key, 1, $sec);
            $CI->cache->save($cache_remain_time, $current_time_plus, $sec * 2);
        }
        else{

            $requests = $CI->cache->get($cache_key);

            $time_lost = $CI->cache->get($cache_remain_time);

            if($current_time > $time_lost){

                //as first time request
                $current_time_plus = date("Y-m-d H:i:s", strtotime("+".$sec." seconds"));

                $CI->cache->save($cache_key, 1, $sec);
                $CI->cache->save($cache_remain_time, $current_time_plus, $sec * 2);

            }
            else{
                $CI->cache->save($cache_key, $requests + 1, $sec);
            }

            $requests = $CI->cache->get($cache_key);
            if($requests > $max_requests){
                header("HTTP/1.0 429 Too Many Requests");
                exit;
            }

        }

    }

}