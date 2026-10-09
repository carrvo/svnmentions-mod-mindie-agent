<?php
$supported_types = array('url', 'text');
$supported_names = array('me', 'url', '\w+');
$expected_token_field = array('oauth_token');
function cmpLoginField($a, $b) {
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
function findAccessToken($auth) {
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
$type_regex = 'type="(?<type>' . implode('|', $supported_types) . ')"'
$name_regex = 'name="(?<name>' . implode('|', $supported_names) . ')"'
$num_matches = preg_match_all("/<input .*($type_regex.*$name_regex|$name_regex.*$type_regex)/", $body, $input_tags, PREG_SET_ORDER);
usort($input_tags, "cmpLoginField");
$login_field = $input_tags[0]; // assume first sorted is the correct one...
$idp_request = login($url, $login_field);
$idp_request = followRedirectsToApp($idp_request);
$auth = authenticate($idp_request);
$access_token = findAccessToken($auth);
if ($access_token !== NULL && $access_token !== '') {
    curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BEARER);
    curl_setopt($curl, CURLOPT_XOAUTH2_BEARER, $access_token);
    curl_setopt($curl, CURLOPT_COOKIE, "oauth_token=$access_token");
}
?>
