<?php

/**
 * User acknowledgement APIs (status check + submit).
 *
 * Security standard:
 * - Direct script access blocked via BASEPATH.
 * - Every public API requires POST user_id and Authorization header.
 * - Token is validated with user_id through authorizationcheck / validateHeaderToken
 *   (active user, matching Authorization column, not deleted).
 * - DB reads/writes use the authenticated token user_id, not a client-supplied id after auth.
 * - Queries go through Sitefunction helpers (CI query bindings, no string-concatenated SQL).
 * - activity_status is restricted to 0 or 1.
 * - Exceptions are caught and not returned to the client.
 *
 * @Nilesh@10092026
 */

if (! defined('BASEPATH')) exit('No direct script access allowed');

require APPPATH . '/libraries/REST_Controller.php';

class UserAcknowledgmentController extends REST_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Sitefunction');
        $this->load->library('authorizationcheck');
    }

    /**
     * Check whether the logged-in user has already responded to the latest active acknowledgement.
     *
     * Activity:
     * 1. Validate required POST user_id and Authorization token.
     * 2. Load the latest active row from user_acknowledgement.
     * 3. Look up user_acknowledgement_activity for that acknowledgement + authenticated user.
     * 4. If activity exists, return already acknowledged.
     * 5. If not, return pending with the acknowledgement content in Root (popup payload).
     *
     * Security:
     * - Auth token must match user_id (checkAuthorization).
     * - Uses authenticated user_id from the token for the activity lookup (prevents IDOR).
     * - Only active, non-deleted acknowledgement rows are read.
     *
     * POST api/v4/user/acknowledgement/status/check
     * @param int user_id
     * @header Authorization
     */
    public function userAcknowledgementStatusCheck_post()
    {
        try {
            $decodedToken = $this->validateAcknowledgementApiRequest();
            $user_id = (int) $decodedToken->user_id;

            $acknowledgement = $this->getLatestActiveAcknowledgement();
            if (empty($acknowledgement)) {
                $response = [
                    'status' => 'error',
                    'message' => 'No record found',
                    'Root' => []
                ];
                $this->response($response, 404);
            }

            $activity = $this->getUserAcknowledgementActivity($user_id, (int) $acknowledgement->id);
            if (!empty($activity)) {
                $response = [
                    'status' => 'success',
                    'message' => 'User already acknowledged',
                    'is_acknowledged' => true,
                    'activity_status' => (int) $activity->activity_status,
                    'Root' => []
                ];
                $this->response($response, 200);
            }

            $response = [
                'status' => 'success',
                'message' => 'Acknowledgement pending',
                'is_acknowledged' => false,
                'Root' => $acknowledgement
            ];
            $this->response($response, 200);

        } catch (Exception $e) {
            $this->sendAcknowledgementApiError($e);
        }
    }

    /**
     * Save the logged-in user's acknowledgement response when status is still pending.
     *
     * Activity:
     * 1. Validate required POST user_id, acknowledgement_id, and Authorization token.
     * 2. Load that active acknowledgement by acknowledgement_id.
     * 3. If activity already exists for this user, return already acknowledged (no duplicate insert).
     * 4. If pending, insert user_acknowledgement_activity with user_id and activity_status.
     *
     * Security:
     * - Auth token must match user_id (checkAuthorization).
     * - Insert uses authenticated token user_id, not a different posted user_id.
     * - acknowledgement_id is required and must match an active, non-deleted acknowledgement.
     * - activity_status is forced to 0 (rejected) or 1 (accepted) only.
     * - Insert goes through Sitefunction::insertData (bound query, strip_tags on strings).
     *
     * POST api/v4/user/acknowledgement/update
     * @param int user_id
     * @param int acknowledgement_id
     * @param int activity_status optional 0 rejected / 1 accepted (default 1)
     * @header Authorization
     */
    public function userAcknowledgementUpdate_post()
    {
        try {
            $decodedToken = $this->validateAcknowledgementApiRequest(array('user_id', 'acknowledgement_id'));
            $user_id = (int) $decodedToken->user_id;
            $acknowledgement_id = (int) $this->postedAckValue('acknowledgement_id');

            $acknowledgement = $this->getLatestActiveAcknowledgement($acknowledgement_id);
            if (empty($acknowledgement)) {
                $response = [
                    'status' => 'error',
                    'message' => 'No record found',
                    'Root' => []
                ];
                $this->response($response, 404);
            }

            $activity = $this->getUserAcknowledgementActivity($user_id, (int) $acknowledgement->id);
            if (!empty($activity)) {
                $response = [
                    'status' => 'success',
                    'message' => 'User already acknowledged',
                    'is_acknowledged' => true,
                    'activity_status' => (int) $activity->activity_status,
                    'Root' => []
                ];
                $this->response($response, 200);
            }

            $activity_status = $this->getPostedActivityStatus();
            $insert_id = $this->saveUserAcknowledgementActivity(
                $user_id,
                (int) $acknowledgement->id,
                $activity_status
            );

            $response = [
                'status' => 'success',
                'message' => 'Acknowledgement updated successfully',
                'is_acknowledged' => true,
                'activity_status' => $activity_status,
                'Root' => ['acknowledgement_activity_id' => $insert_id]
            ];
            $this->response($response, 200);

        } catch (Exception $e) {
            $this->sendAcknowledgementApiError($e);
        }
    }

    /**
     * Validate POST user_id and Authorization header against the users table.
     *
     * Activity: required-field check, then token + user_id match via checkAuthorization.
     * Security: rejects missing params (403 incomplete) and invalid/expired token (403 invalid).
     * Does not skip mandatory-password validation (checkAuthorization with no is_screen flag).
     *
     * @param array|null $requiredFields extra POST fields; defaults to user_id
     * @return object authenticated user row from validateHeaderToken
     */
    private function validateAcknowledgementApiRequest($requiredFields = null)
    {
        if ($requiredFields === null) {
            $requiredFields = array('user_id');
        }
        $this->hydrateAckPostFields($requiredFields);
        $param_error = $this->authorizationcheck->checkRequiredParameters($requiredFields, 'post');
        if ($param_error) {
            $this->response($param_error, 403);
        }

        $decodedToken = $this->authorizationcheck->checkAuthorization();
        if (!$decodedToken) {
            $response = [
                'status' => 'invalid',
                'message' => SESSION_EXPIRE_MSG
            ];
            $this->response($response, 403);
        }

        return $decodedToken;
    }

    /**
     * Latest active acknowledgement content shown to the user.
     *
     * Activity: reads user_acknowledgement where status is active (1) and not soft-deleted, newest id first.
     * Security: no user input in this query; only server-side filters.
     *
     * @return object|null
     */
    private function getLatestActiveAcknowledgement($acknowledgement_id = null)
    {
        $where = array(
            'acknowlegment_status' => 1,
            'deleted_at' => '0000-00-00 00:00:00'
        );
        if ($acknowledgement_id) {
            $where['id'] = $acknowledgement_id;
        }
        $acknowledgement_list = $this->Sitefunction->fetchData('user_acknowledgement', $where, null, 'id', 'DESC');
        if (empty($acknowledgement_list)) {
            return null;
        }
        return $acknowledgement_list[0];
    }

    /**
     * User response row for one acknowledgement.
     *
     * Activity: reads user_acknowledgement_activity by acknowledgement_id + user_id, ignoring soft-deleted rows.
     * Security: values are bound through get_where; user_id must be the authenticated id from the caller.
     *
     * @param int $user_id
     * @param int $acknowledgement_id
     * @return object|false
     */
    private function getUserAcknowledgementActivity($user_id, $acknowledgement_id)
    {
        return $this->Sitefunction->fetchDataSingleRow(
            'user_acknowledgement_activity',
            array(
                'acknowledgement_id' => $acknowledgement_id,
                'user_id' => $user_id,
                'deleted_at' => '0000-00-00 00:00:00'
            )
        );
    }

    /**
     * Whitelist posted activity_status.
     *
     * Activity: 0 = rejected, 1 = accepted. Missing/invalid values default to accepted (1).
     * Security: any value other than 0 is stored as 1 so arbitrary integers cannot be written.
     *
     * @return int
     */
    private function getPostedActivityStatus()
    {
        $activity_status = $this->postedAckValue('activity_status');
        if ((int) $activity_status === 0) {
            return 0;
        }
        return 1;
    }

    /**
     * Read a POST field from REST args first, then CI input.
     */
    private function postedAckValue($key)
    {
        $fromRest = $this->post($key);
        if ($fromRest !== false && $fromRest !== null && $fromRest !== '') {
            return $fromRest;
        }
        return $this->input->post($key);
    }

    /**
     * Copy REST body fields into $_POST so checkAuthorization can read user_id.
     */
    private function hydrateAckPostFields($fields)
    {
        foreach ($fields as $field) {
            if ($this->input->post($field)) {
                continue;
            }
            $fromRest = $this->post($field);
            if ($fromRest === false || $fromRest === null || $fromRest === '') {
                continue;
            }
            $_POST[$field] = $fromRest;
        }
    }

    /**
     * Insert the user acknowledgement row without leaking a DB HTML error page.
     */
    private function saveUserAcknowledgementActivity($user_id, $acknowledgement_id, $activity_status)
    {
        $prevDebug = $this->db->db_debug;
        $this->db->db_debug = false;
        $insert_id = $this->Sitefunction->insertData('user_acknowledgement_activity', array(
            'acknowledgement_id' => $acknowledgement_id,
            'user_id' => $user_id,
            'activity_status' => $activity_status,
            'created_at' => CURRENT_DATETIME,
            'updated_at' => CURRENT_DATETIME
        ));
        $error = $this->db->error();
        $this->db->db_debug = $prevDebug;

        if (!empty($error['code'])) {
            throw new Exception('Failed to save acknowledgement');
        }
        return $insert_id;
    }

    /**
     * API exception response.
     *
     * Activity: log the real error server-side and return a generic 500 payload.
     * Security: exception text is not sent to the client.
     *
     * @param Exception $e
     * @return void
     */
    private function sendAcknowledgementApiError($e)
    {
        log_message('error', 'UserAcknowledgmentController: ' . $e->getMessage());
        $error = [
            'status' => 'error',
            'message' => 'Something went wrong'
        ];
        $this->response($error, 500);
    }
}
