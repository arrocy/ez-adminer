@php
if (! function_exists('adminer_object')) {
    function adminer_object(): Adminer\Plugins
    {
        return new Adminer\Plugins([new Adminer\Password(setting('adminer_password_hashed', ''))]);
    }
}

include $adminerScriptPath;
@endphp
