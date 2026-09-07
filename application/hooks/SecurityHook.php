<?php
defined('BASEPATH') OR exit('No direct script access allowed');
//@kiran@25022026#newvapt2026 - Sanitize all input data
class SecurityHook {

    public function handleSecurity(){
        $this->sanitizeGet();
    }
    
    private function sanitizeGet(){
        $CI =& get_instance();
        $get = $CI->input->get(NULL, FALSE); // don't auto xss_clean
        if (!empty($get)) {
            $_GET = $this->cleanArray($get);
        }
    }

    private function cleanArray($data){
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = $this->cleanArray($value);
            } 
            elseif (is_string($value)) {
                // Remove <script> tags
                $value = preg_replace('#<script(.*?)>(.*?)</script>#is', '', $value);
                // Remove iframe, object, embed tags
                $value = preg_replace('#<(iframe|object|embed)(.*?)>(.*?)</\1>#is', '', $value);
                // Remove inline event handlers (onclick, onerror, etc.)
                $value = preg_replace('/on\w+="[^"]*"/i', '', $value);
                // Remove javascript: protocol
                $value = preg_replace('/javascript:/i', '', $value);
                $data[$key] = $value;
            }
        }
        return $data;
    }
}