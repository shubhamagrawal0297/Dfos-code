<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//@mitesh@24082026#hideFromSidebar - Block direct URLs for hidden sidebar items; send user back to referrer
class HideFromSidebarDirectAccess
{
    public function enforce()
    {
        if (is_cli()) {
            return;
        }
        $CI =& get_instance();
        if (!isset($CI->UserPersona)) {
            return;
        }
        $CI->UserPersona->enforceHiddenSidebarDirectAccess();
    }
}
