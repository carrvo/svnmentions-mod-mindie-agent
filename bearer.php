<?php
function cmpLoginField($a, $b) {
    # prioritize type="url"
    if ($a['type'] !== $b['type']) {
        return $a['type'] === 'url' ? -1 : +1;
    }
    # check if same name! this should never be the case according to the spec
    if ($a['name'] !== $b['name']) {
        return 0;
    }
    # then deal with name="" priorities
    foreach (array('me', 'url') as $known) {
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
$num_matches = preg_match_all('/<input .*(type="(?<type>url|text)".*name="(?<name>\w+)"|name="(?<name>\w+)".*type="(?<type>url|text)")/', $body, $input_tags, PREG_SET_ORDER);
usort($input_tags, "cmpLoginField");
$login_field = $input_tags[0]; // assume first sorted is the correct one...
$idp_request = login($url, $login_field);
$idp_request = followRedirectsToApp($idp_request);
$auth = authenticate($idp_request);
$access_token = $auth['oauth_token']['value'];
if ($access_token !== NULL && $access_token !== '') {
    curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BEARER);
    curl_setopt($curl, CURLOPT_XOAUTH2_BEARER, $access_token);
    curl_setopt($curl, CURLOPT_COOKIE, "oauth_token=$access_token");
}
?>
