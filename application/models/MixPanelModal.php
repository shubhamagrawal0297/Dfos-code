<?php

class MixPanelModal extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        //@mitesh@mixpanel
        try {
            // Attempt to create a Mixpanel instance
            $this->mp = Mixpanel::getInstance(MIXPANEL_TOKEN);
        } catch (\Throwable $e) {  // Catch any error if the Mixpanel class is not found
            $this->mp = null;
        }
    }

    public function setupProfile($login_data)
    {
        if ($this->mp) {
            $this->mp->people->set($login_data->user_id, array(
                '$email'        => $login_data->email,
                '$name'         => $login_data->firstname . " " . $login_data->lastname,
                'Platform'      => 'web',
                'Company'       => $login_data->company_name,
                'Config Url'    => base_url(),
                'IP Adddress'   => getIpAddress(),
                'User Agent'    => getBrowserData()
            ));
        }
    }

    public function trackActivity($userId, $eventName, $trackData)
    {
        if ($this->mp) {
            $this->mp->identify($userId);

            $trackData['Config Url'] = base_url();
            $trackData['IP Adddress'] = getIpAddress();
            $trackData['User Agent'] = getBrowserData();

            $this->mp->track($eventName, $trackData);
        }
    }
}
