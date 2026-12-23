<?php
global $supported_types, $supported_names, $expected_token_field;
if (getenv('SELFAUTH_SQLITE_PATH') === FALSE) {
    echo "[SVNmentions+MIndie-Agent] missing environment SELFAUTH_SQLITE_PATH\n"; // to be logged
    return FALSE;
}
if (getenv('MINTOKEN_CURL_TIMEOUT') === FALSE) {
    echo "[SVNmentions+MIndie-Agent] missing environment MINTOKEN_CURL_TIMEOUT\n"; // to be logged
    return FALSE;
}
if (getenv('MIndieAgentPath') === FALSE) {
    echo "[SVNmentions+MIndie-Agent] missing environment MIndieAgentPath\n"; // to be logged
    return FALSE;
}
if (getenv('MIndieAgentAgent') === FALSE) {
    echo "[SVNmentions+MIndie-Agent] missing environment MIndieAgentAgent\n"; // to be logged
    return FALSE;
}
if (getenv('HTTP_HOST') === FALSE) {
    echo "[SVNmentions+MIndie-Agent] missing environment HTTP_HOST\n"; // to be logged
    return FALSE;
}
$_SERVER['HTTP_HOST'] = getenv('HTTP_HOST');
if ($_SERVER['HTTP_HOST'] === NULL) {
    echo "[SVNmentions+MIndie-Agent] missing environment \$_SERVER['HTTP_HOST']\n"; // to be logged
    return FALSE;
}
if (getenv('HTTPS') === FALSE) {
    echo "[SVNmentions+MIndie-Agent] missing environment HTTPS\n"; // to be logged
    return FALSE;
}
if (getenv('HTTPS') === 'TRUE') {
    $_SERVER['HTTPS'] = TRUE;
}
/*
echo "[SVNmentions+MIndie-Agent] environment\n"; // to be logged
echo "[SVNmentions+MIndie-Agent]   SELFAUTH_SQLITE_PATH=" . getenv('SELFAUTH_SQLITE_PATH') . "\n"; // to be logged
echo "[SVNmentions+MIndie-Agent]   MINTOKEN_CURL_TIMEOUT=" . getenv('MINTOKEN_CURL_TIMEOUT') . "\n"; // to be logged
echo "[SVNmentions+MIndie-Agent]   MIndieAgentPath=" . getenv('MIndieAgentPath') . "\n"; // to be logged
echo "[SVNmentions+MIndie-Agent]   MIndieAgentAgent=" . getenv('MIndieAgentAgent') . "\n"; // to be logged
echo "[SVNmentions+MIndie-Agent]   HTTP_HOST=" . getenv('HTTP_HOST') . "\n"; // to be logged
echo "[SVNmentions+MIndie-Agent]   HTTPS=" . getenv('HTTPS') . "\n"; // to be logged
*/
$supported_types = array('url', 'text');
$supported_names = array('me', 'url', '\w+');
$expected_token_field = array('oauth_token');
if (!function_exists('cmpLoginField')) {
    function cmpLoginField($a, $b) {
        global $supported_types, $supported_names;
        # deal with type="" priorities
        if ($a['type'] !== $b['type']) {
            foreach ($supported_types as $known) {
                if ($a['type'] === $known) {
                    return -1;
                }
                if ($b['type'] === $known) {
                    return +1;
                }
            }
        }
        # check if same name! this should never be the case according to the spec
        if ($a['name'] !== $b['name']) {
            return 0;
        }
        # then deal with name="" priorities
        foreach ($supported_names as $known) {
            if ($a['name'] === $known) {
                return -1;
            }
            if ($b['name'] === $known) {
                return +1;
            }
        }
        # finally refuse to decide
        return 0;
    }
}
if (!function_exists('findAccessToken')) {
    function findAccessToken($auth) {
        global $expected_token_field;
        foreach ($expected_token_field as $field) {
            if (isset($auth[$field])) {
                if (isset($auth[$field]['value'])) {
                    return $auth[$field]['value'];
                }
                else {
                    return $auth[$field];
                }
            }
        }
        return NULL;
    }
}
require_once '/usr/src/mindie-agent/agent.php';
try {
    $issuer = 'http' . (isset($_SERVER['HTTPS']) ? 's' : '') . '://' . $_SERVER['HTTP_HOST'];
    $app_url = $issuer . getenv('MIndieAgentPath');
    echo "[SVNmentions+MIndie-Agent] issuer $issuer for app $app_url\n"; // to be logged
    setup($issuer, $app_url);
    $type_regex = 'type="(?<type>' . implode('|', $supported_types) . ')"';
    $name_regex = 'name="(?<name>' . implode('|', $supported_names) . ')"';
    $num_matches = preg_match_all("/<input .*(?=.*?$type_regex)(?=.*?$name_regex)/", $body, $input_tags, PREG_SET_ORDER);
    usort($input_tags, "cmpLoginField");
    $login_field = $input_tags[0]['name']; // assume first sorted is the correct one...
    $idp_request = login($url, $login_field);
    $idp_request = followRedirectsToApp($idp_request);
    $auth = authenticate($idp_request);
    $access_token = findAccessToken($auth);
    if ($access_token !== NULL && $access_token !== '') {
        curl_setopt($curl, CURLOPT_USERAGENT, getenv('MIndieAgentAgent'));
        curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BEARER);
        curl_setopt($curl, CURLOPT_XOAUTH2_BEARER, $access_token);
        curl_setopt($curl, CURLOPT_COOKIE, "oauth_token=$access_token");
    }
} catch (Exception $ex) {
    echo "[SVNmentions+MIndie-Agent] setup " . $ex->getMessage() . "\n"; // to be logged
    return FALSE;
}
?>
