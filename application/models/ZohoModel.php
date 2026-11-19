<?php 
class ZohoModel extends CI_Model {

	public function GetEmbedURL($DB_NAME, $TABLE_NAME, $criteria)
    {   
        include ('./assets/zohoapi/ReportClient.php') ;
        $EMAIL_ID = "nishant.srivastav@designx.in";
        $this->config->load('integrations', true);
        $CLIENT_ID = $this->config->item('zoho_client_id', 'integrations');
        $CLIENT_SECRET = $this->config->item('zoho_client_secret', 'integrations');
        $REFRESH_TOKEN = $this->config->item('zoho_refresh_token', 'integrations');
        // $DB_NAME = "QA_webdesig_ifactory_tf";
        // $TABLE_NAME = "Tags_dashboard";
        // $criteria = "('module_id' = '7' and 'user_id' = '27')"; 

        $report_client_request = new ReportClient($CLIENT_ID, $CLIENT_SECRET, $REFRESH_TOKEN);
        $uri = $report_client_request->getURI($EMAIL_ID, $DB_NAME, $TABLE_NAME);
        $embed_url = $report_client_request->getEmbedURL($uri ,$criteria);
        return $embed_url;	
    }
}
