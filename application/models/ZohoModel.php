<?php 
class ZohoModel extends CI_Model {

	public function GetEmbedURL($DB_NAME, $TABLE_NAME, $criteria)
    {   
        include ('./assets/zohoapi/ReportClient.php') ;
        $EMAIL_ID = "nishant.srivastav@designx.in";
        $CLIENT_ID = "1000.CS3GOBOCMRQNWVB34V8YGTIXQZGYSH";
        $CLIENT_SECRET = "d6ad3d8298e75b60d997b4e0502ce7ea661ac0babd";
        $REFRESH_TOKEN = "1000.8e4140049ff668a59f2cfbb9e955342b.f5bb1e2df10ea3d74af70cb323a5b090";
        // $DB_NAME = "QA_webdesig_ifactory_tf";
        // $TABLE_NAME = "Tags_dashboard";
        // $criteria = "('module_id' = '7' and 'user_id' = '27')"; 

        $report_client_request = new ReportClient($CLIENT_ID, $CLIENT_SECRET, $REFRESH_TOKEN);
        $uri = $report_client_request->getURI($EMAIL_ID, $DB_NAME, $TABLE_NAME);
        $embed_url = $report_client_request->getEmbedURL($uri ,$criteria);
        return $embed_url;	
    }
}
