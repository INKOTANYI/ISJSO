<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>New Application</title>
  @vite('resources/js/main.js')
</head>
<body>
  <div id="spa-root"></div>
</body>
</html>
