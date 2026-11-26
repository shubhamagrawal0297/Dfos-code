<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class VishReportTokenHook
{
    public function inject()
    {
        $CI =& get_instance();
        $output = $CI->output->get_output();
        if (!$this->shouldRewrite($output)) {
            return;
        }
        $token = dfos_dashboard_auth_token();
        if ($token === '') {
            return;
        }
        $rewritten = preg_replace_callback(
            '/reporturl=([^"\'\s<>]+)/i',
            function ($matches) use ($token) {
                return $this->rewriteReportUrl($matches[1], $token);
            },
            $output
        );
        if (is_string($rewritten)) {
            $CI->output->set_output($rewritten);
        }
    }

    private function shouldRewrite($output)
    {
        return is_string($output) && $output !== '' && strpos($output, 'vish-bi') !== false;
    }

    private function rewriteReportUrl($encodedReportUrl, $token)
    {
        $decoded = urldecode(html_entity_decode($encodedReportUrl, ENT_QUOTES, 'UTF-8'));
        if (!is_vish_bi_report_url($decoded)) {
            return 'reporturl=' . $encodedReportUrl;
        }
        $withToken = append_dashboard_auth_token($decoded, $token);
        if ($withToken === $decoded) {
            return 'reporturl=' . $encodedReportUrl;
        }
        return 'reporturl=' . urlencode($withToken);
    }
}
