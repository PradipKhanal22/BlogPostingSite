<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Signing in…</title>
</head>
<body>
<script>
(function(){
    try {
        if (window.opener && !window.opener.closed) {
            window.opener.postMessage({type: 'social_auth', status: 'success'}, window.location.origin || '*');
            window.close();
        } else {
            // Not a popup, redirect to homepage
            window.location = '/';
        }
    } catch (e) {
        window.location = '/';
    }
})();
</script>
</body>
</html>
