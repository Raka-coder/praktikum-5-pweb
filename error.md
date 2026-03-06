# Illuminate\Foundation\ViteManifestNotFoundException - Internal Server Error

Vite manifest not found at: C:\xampp\htdocs\kampus-app\public\build/manifest.json

PHP 8.2.12
Laravel 12.53.0
localhost:8000

## Stack Trace

0 - vendor\laravel\framework\src\Illuminate\Foundation\Vite.php:946
1 - vendor\laravel\framework\src\Illuminate\Foundation\Vite.php:384
2 - resources\views\matkul\index.blade.php:8
3 - vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php:123
4 - vendor\laravel\framework\src\Illuminate\Filesystem\Filesystem.php:124
5 - vendor\laravel\framework\src\Illuminate\View\Engines\PhpEngine.php:57
6 - vendor\laravel\framework\src\Illuminate\View\Engines\CompilerEngine.php:76
7 - vendor\laravel\framework\src\Illuminate\View\View.php:208
8 - vendor\laravel\framework\src\Illuminate\View\View.php:191
9 - vendor\laravel\framework\src\Illuminate\View\View.php:160
10 - vendor\laravel\framework\src\Illuminate\Http\Response.php:78
11 - vendor\laravel\framework\src\Illuminate\Http\Response.php:34
12 - vendor\laravel\framework\src\Illuminate\Routing\Router.php:939
13 - vendor\laravel\framework\src\Illuminate\Routing\Router.php:906
14 - vendor\laravel\framework\src\Illuminate\Routing\Router.php:821
15 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:180
16 - vendor\laravel\framework\src\Illuminate\Routing\Middleware\SubstituteBindings.php:50
17 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
18 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken.php:87
19 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
20 - vendor\laravel\framework\src\Illuminate\View\Middleware\ShareErrorsFromSession.php:48
21 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
22 - vendor\laravel\framework\src\Illuminate\Session\Middleware\StartSession.php:120
23 - vendor\laravel\framework\src\Illuminate\Session\Middleware\StartSession.php:63
24 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
25 - vendor\laravel\framework\src\Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse.php:36
26 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
27 - vendor\laravel\framework\src\Illuminate\Cookie\Middleware\EncryptCookies.php:74
28 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
29 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:137
30 - vendor\laravel\framework\src\Illuminate\Routing\Router.php:821
31 - vendor\laravel\framework\src\Illuminate\Routing\Router.php:800
32 - vendor\laravel\framework\src\Illuminate\Routing\Router.php:764
33 - vendor\laravel\framework\src\Illuminate\Routing\Router.php:753
34 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Kernel.php:200
35 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:180
36 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\TransformsRequest.php:21
37 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull.php:31
38 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
39 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\TransformsRequest.php:21
40 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\TrimStrings.php:51
41 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
42 - vendor\laravel\framework\src\Illuminate\Http\Middleware\ValidatePostSize.php:27
43 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
44 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance.php:109
45 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
46 - vendor\laravel\framework\src\Illuminate\Http\Middleware\HandleCors.php:61
47 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
48 - vendor\laravel\framework\src\Illuminate\Http\Middleware\TrustProxies.php:58
49 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
50 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Middleware\InvokeDeferredCallbacks.php:22
51 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
52 - vendor\laravel\framework\src\Illuminate\Http\Middleware\ValidatePathEncoding.php:26
53 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:219
54 - vendor\laravel\framework\src\Illuminate\Pipeline\Pipeline.php:137
55 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Kernel.php:175
56 - vendor\laravel\framework\src\Illuminate\Foundation\Http\Kernel.php:144
57 - vendor\laravel\framework\src\Illuminate\Foundation\Application.php:1220
58 - public\index.php:20
59 - vendor\laravel\framework\src\Illuminate\Foundation\resources\server.php:23

## Request

GET /matkul

## Headers

* **host**: localhost:8000
* **connection**: keep-alive
* **cache-control**: max-age=0
* **sec-ch-ua**: "Not:A-Brand";v="99", "Microsoft Edge";v="145", "Chromium";v="145"
* **sec-ch-ua-mobile**: ?0
* **sec-ch-ua-platform**: "Windows"
* **upgrade-insecure-requests**: 1
* **user-agent**: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36 Edg/145.0.0.0
* **accept**: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.7
* **sec-fetch-site**: same-origin
* **sec-fetch-mode**: navigate
* **sec-fetch-user**: ?1
* **sec-fetch-dest**: document
* **referer**: http://localhost:8000/matkul
* **accept-encoding**: gzip, deflate, br, zstd
* **accept-language**: en-US,en;q=0.9
* **cookie**: sb-oqojyqiyjuorvhyjrlli-auth-token=base64-eyJhY2Nlc3NfdG9rZW4iOiJleUpoYkdjaU9pSklVekkxTmlJc0ltdHBaQ0k2SWt4a1JEWkdjbkJHZDFOUGJGTk1SMlVpTENKMGVYQWlPaUpLVjFRaWZRLmV5SnBjM01pT2lKb2RIUndjem92TDI5eGIycDVjV2w1YW5WdmNuWm9lV3B5Ykd4cExuTjFjR0ZpWVhObExtTnZMMkYxZEdndmRqRWlMQ0p6ZFdJaU9pSTNOVGt6WlRBMVlpMW1ZMkV6TFRRd01ETXRPVEZsWVMweFlqTXhNamswWXpZeE5qUWlMQ0poZFdRaU9pSmhkWFJvWlc1MGFXTmhkR1ZrSWl3aVpYaHdJam94TnpVMk9UZ3pPVE0wTENKcFlYUWlPakUzTlRZNU9EQXpNelFzSW1WdFlXbHNJam9pYVc1amRXUmxiSFJoUUdkdFlXbHNMbU52YlNJc0luQm9iMjVsSWpvaUlpd2lZWEJ3WDIxbGRHRmtZWFJoSWpwN0luQnliM1pwWkdWeUlqb2laVzFoYVd3aUxDSndjbTkyYVdSbGNuTWlPbHNpWlcxaGFXd2lYWDBzSW5WelpYSmZiV1YwWVdSaGRHRWlPbnNpWlcxaGFXd2lPaUpwYm1OMVpHVnNkR0ZBWjIxaGFXd3VZMjl0SWl3aVpXMWhhV3hmZG1WeWFXWnBaV1FpT25SeWRXVXNJbVoxYkd4ZmJtRnRaU0k2SWxKaGEyRWdVbVZ6ZEhVaUxDSndhRzl1WlY5MlpYSnBabWxsWkNJNlptRnNjMlVzSW5OMVlpSTZJamMxT1RObE1EVmlMV1pqWVRNdE5EQXdNeTA1TVdWaExURmlNekV5T1RSak5qRTJOQ0lzSW5WelpYSnVZVzFsSWpvaVVtRnJZU0o5TENKeWIyeGxJam9pWVhWMGFHVnVkR2xqWVhSbFpDSXNJbUZoYkNJNkltRmhiREVpTENKaGJYSWlPbHQ3SW0xbGRHaHZaQ0k2SW5CaGMzTjNiM0prSWl3aWRHbHRaWE4wWVcxd0lqb3hOelUyT1Rnd016TTBmVjBzSW5ObGMzTnBiMjVmYVdRaU9pSXpaRFV3WXpKbE15MWlNV1kxTFRSaU4ySXRPV05qTkMxbU5HSTNZamc0TXpReE56Y2lMQ0pwYzE5aGJtOXVlVzF2ZFhNaU9tWmhiSE5sZlEuWjQxSktUdVRzeUl2c0RHN0ZuZ002YW1OX0ZGbDh5eWQzbXAxLWg0dHVRayIsInRva2VuX3R5cGUiOiJiZWFyZXIiLCJleHBpcmVzX2luIjozNjAwLCJleHBpcmVzX2F0IjoxNzU2OTgzOTM0LCJyZWZyZXNoX3Rva2VuIjoiN3h5ZzdqdDdrdm5tIiwidXNlciI6eyJpZCI6Ijc1OTNlMDViLWZjYTMtNDAwMy05MWVhLTFiMzEyOTRjNjE2NCIsImF1ZCI6ImF1dGhlbnRpY2F0ZWQiLCJyb2xlIjoiYXV0aGVudGljYXRlZCIsImVtYWlsIjoiaW5jdWRlbHRhQGdtYWlsLmNvbSIsImVtYWlsX2NvbmZpcm1lZF9hdCI6IjIwMjUtMDgtMDFUMDY6MTA6MTIuMDMzMDE0WiIsInBob25lIjoiIiwiY29uZmlybWF0aW9uX3NlbnRfYXQiOiIyMDI1LTA4LTAxVDA2OjA5OjQ4LjUzNDE4M1oiLCJjb25maXJtZWRfYXQiOiIyMDI1LTA4LTAxVDA2OjEwOjEyLjAzMzAxNFoiLCJsYXN0X3NpZ25faW5fYXQiOiIyMDI1LTA5LTA0VDEwOjA1OjM0LjkwMTY4MzgyN1oiLCJhcHBfbWV0YWRhdGEiOnsicHJvdmlkZXIiOiJlbWFpbCIsInByb3ZpZGVycyI6WyJlbWFpbCJdfSwidXNlcl9tZXRhZGF0YSI6eyJlbWFpbCI6ImluY3VkZWx0YUBnbWFpbC5jb20iLCJlbWFpbF92ZXJpZmllZCI6dHJ1ZSwiZnVsbF9uYW1lIjoiUmFrYSBSZXN0dSIsInBob25lX3ZlcmlmaWVkIjpmYWxzZSwic3ViIjoiNzU5M2UwNWItZmNhMy00MDAzLTkxZWEtMWIzMTI5NGM2MTY0IiwidXNlcm5hbWUiOiJSYWthIn0sImlkZW50aXRpZXMiOlt7ImlkZW50aXR5X2lkIjoiZDU4MTAwNDItNzZlYS00NDFmLWI3ZDMtZjMwZDcyZTQ1YzkwIiwiaWQiOiI3NTkzZTA1Yi1mY2EzLTQwMDMtOTFlYS0xYjMxMjk0YzYxNjQiLCJ1c2VyX2lkIjoiNzU5M2UwNWItZmNhMy00MDAzLTkxZWEtMWIzMTI5NGM2MTY0IiwiaWRlbnRpdHlfZGF0YSI6eyJlbWFpbCI6ImluY3VkZWx0YUBnbWFpbC5jb20iLCJlbWFpbF92ZXJpZmllZCI6dHJ1ZSwiZnVsbF9uYW1lIjoiUmFrYSBSZXN0dSIsInBob25lX3ZlcmlmaWVkIjpmYWxzZSwic3ViIjoiNzU5M2UwNWItZmNhMy00MDAzLTkxZWEtMWIzMTI5NGM2MTY0IiwidXNlcm5hbWUiOiJSYWthIn0sInByb3ZpZGVyIjoiZW1haWwiLCJsYXN0X3NpZ25faW5fYXQiOiIyMDI1LTA4LTAxVDA2OjA5OjQ4LjUxOTE2WiIsImNyZWF0ZWRfYXQiOiIyMDI1LTA4LTAxVDA2OjA5OjQ4LjUxOTIyWiIsInVwZGF0ZWRfYXQiOiIyMDI1LTA4LTAxVDA2OjA5OjQ4LjUxOTIyWiIsImVtYWlsIjoiaW5jdWRlbHRhQGdtYWlsLmNvbSJ9XSwiY3JlYXRlZF9hdCI6IjIwMjUtMDgtMDFUMDY6MDk6NDguNTAxNDYzWiIsInVwZGF0ZWRfYXQiOiIyMDI1LTA5LTA0VDEwOjA1OjM0LjkwMzMzN1oiLCJpc19hbm9ueW1vdXMiOmZhbHNlfSwid2Vha19wYXNzd29yZCI6bnVsbH0; rl_anonymous_id=RudderEncrypt%3AU2FsdGVkX184xsPJX4JPWGfyKBjq50Ga8yDwHg0svd63FqDw5Sjdb%2BuzxiP8D6d78kL6lj8EDxJeh%2FViyX6itw%3D%3D; rl_group_id=RudderEncrypt%3AU2FsdGVkX19PBMNWSd3ezsQxapkKMi0RNLn0b%2BtK1dQ%3D; rl_group_trait=RudderEncrypt%3AU2FsdGVkX19HjGhjUWCl1%2BR%2FQWmR6gHZ8VQ3OPhFFYY%3D; rl_page_init_referrer=RudderEncrypt%3AU2FsdGVkX1%2BlbQoCToJMU2rJc%2B8WkuF%2BYrhZ7HXR5j4%3D; rl_page_init_referring_domain=RudderEncrypt%3AU2FsdGVkX19SFz3YLuoAoaYgmCmdVrlsZNWYt5IUXoI%3D; rl_user_id=RudderEncrypt%3AU2FsdGVkX1%2B%2FLZ2qy2%2FzwG9IwSmuDeUpW5N%2FJNzROHqxewH%2BU2TX%2B3f7iFzSLEpX3Hueb3baZO5fPSM%2FhXprAZfYoLNywntwbRnjwMXXYUwTbBanrFWIcFFtaJe0WGP2mhCs90BmRX6tUpri1sfPJMIEzqZH54OUSLzn3TipSuk%3D; rl_trait=RudderEncrypt%3AU2FsdGVkX19itdRcuc3LF8UTi7WH%2BCYDUCmq8m%2FIb11xSBDXb8yk5tW8mdAXn2R8SVP%2BP%2F8LwMvaFTFBCaUbnGmHMK1hLnrc86faI4eBoSicfcYNJuK9dh2Mo9S76fKbHBs8u5279eeapSAr52ElUKrTy6H58CySCxQcDtWrxYI%3D; rl_session=RudderEncrypt%3AU2FsdGVkX1%2BmBYlzRZmbdPqsCKICoNBmx0uMu%2FBVAE242u4dh9d6RSofIH4pBzsHRuGHSVEB2BAcOZlxR6EfzOTx9Ef44dM4xH0ml2WApF1MY%2F%2FHtZ56jgSzfEhF2QsU5rQfNhZHEAWjoIZxwgbM9w%3D%3D; ph_phc_4URIAm1uYfJO7j8kWSe0J8lc8IqnstRLS7Jx8NcakHo_posthog=%7B%22distinct_id%22%3A%22b292ec5c55873c2b487650f0a17e08e80ad74d2c41683939f0c4eb56708ebd0d%23416ef536-5ea0-4440-b929-1c95377fffbd%22%2C%22%24sesid%22%3A%5B1766652384249%2C%22019b54b0-1405-72eb-bc00-be68a5d742ff%22%2C1766652384249%5D%2C%22%24epp%22%3Atrue%2C%22%24initial_person_info%22%3A%7B%22r%22%3A%22%24direct%22%2C%22u%22%3A%22http%3A%2F%2Flocalhost%3A5678%2Fsetup%22%7D%7D; XSRF-TOKEN=eyJpdiI6IkFvSXBNMHluWDVXSVBPM3R2NmdqQnc9PSIsInZhbHVlIjoiMFg0eUh3ZzhpYUdHb2c4OGd4MGxGajVlTXZrMmJsREdSYmhjSFN3YTk4MkNPMG1haG5UUS94NGlSYnBaV2NnNlh6aHFCWGQ0U053Ykg1OTlyUnhYT09XOEYzZENObU12M1lKellScFo0bm84ck1GSnJqNE5sNjJnTFhRRW9XRlciLCJtYWMiOiI4ZTU2MGY4MmNmNjY4ZDQ4ZGJhNGUzMjJiMDhkNDdlMjg4MzFhMTUxM2JlNjRhMWE0ZTRkOGVlMDgyNWRhMjZlIiwidGFnIjoiIn0%3D; laravel-session=eyJpdiI6IlhmRHdrSDY3Z09QT0ZqQXdnaUFieFE9PSIsInZhbHVlIjoiak9CbldmZk4zMm50R2liQ3VaTmlibVAvbXUxNVpBTnp6SWxFN28xVzlTcjJlSEtkeGN5WlZDYmJETC9Cak9IMGE3SDl6cFhJdkZtMU96ZUhtaVhpc2xXTld3Rjh3UWZqVFh6S0hUMXJXblFpTjA3YVhDaWk5S3Q2b1BiVWIwb2MiLCJtYWMiOiI3ZjRiOTAxMTBmYmY0MTliYzY3YWM3Yjk3Y2JlNTc5N2JjZDQ3MzYxOTU0NzdkODQzZTg2ZDhiNTM0OGNjZGY4IiwidGFnIjoiIn0%3D

## Route Context

controller: App\Http\Controllers\MatkulController@index
route name: matkul.index
middleware: web

## Route Parameters

No route parameter data available.

## Database Queries

* mysql - select * from `sessions` where `id` = 'ldGe0Aw8zly8iFnxz6yRJFwVeZ7tuweWx0dJ6hte' limit 1 (4.46 ms)
* mysql - select * from `matkuls` (0.8 ms)
