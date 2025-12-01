<!DOCTYPE html>

<html>



<head>

    <title>Subscribing a news user is successful! | {{ $appname }}</title>

    <style>
        body {

            background-color: #f6f6f6;

            font-family: Arial, sans-serif;

            font-size: 16px;

            line-height: 1.5;

            margin: 0;

            padding: 0;

            text-align: left;

            color: #333;

        }



        #all_body {
            padding: 50px;
        }



        h1 {

            color: #000;

            font-size: 24px;

            font-weight: bold;

            margin-bottom: 20px;

        }



        table {

            border-collapse: collapse;

            margin-bottom: 20px;

            width: 100%;

        }



        table td {

            border: 1px solid #ccc;

            padding: 10px;

        }



        table td:first-child {

            font-weight: bold;

            width: 30%;

        }



        .btn {

            background-color: #000000;

            border: none;

            color: #fff !important;

            cursor: pointer;

            display: inline-block;

            font-size: 16px;

            font-weight: bold;

            padding: 10px 20px;

            text-align: center;

            text-decoration: none;

            transition: background-color 0.3s ease-in-out;

            border-radius: 4px;

            transform: all 0.3s;

        }



        .btn:hover {

            background-color: tomato;

        }



        .centered_information {

            /* background: #333; */

            /* color: #fff; */

            font-weight: 600;

            text-align: center;

            display: flex;

            justify-content: center;

            align-items: center;

            height: 250px;

            margin: 50px auto;

        }


        .capitalized {
            text-transform: capitalize;
        }



        
                                                                               
        .sitelogo_image {
            max-width: 100%;
            height: 300px;
        }


        @media only screen and (max-width: 600px) {
            #all_body {
                padding: 15px;
            }

            .sitelogo_image {
                max-width: 100%;
                height: 150px;
            }
        }
    </style>

</head>



<body>

    <div id="all_body">

        <center>

            <img src="{{ url('') }}{{ $sitelogo }}">

        </center>

        <h1>For some reason the agency has removed you from their subscription list from {{ $appname }}! Check below</h1>



        <table>
            <tr>
                <td>Agency Name:</td>
                <td>{{ $agency_name }}</td>
            </tr>
            <tr>
                <td>Agency Type:</td>
                <td class="capitalized">{{ $agency_type }}</td>
            </tr>

            <tr>
                @if ($availibility > 0)
                    <td>Login URL:</td>
                    <td>
                        <a href="{{ url('') }}/sign-in">Click to signin and check!</a> <br>
                    </td>
                @else
                    <td>Signup URL:</td>
                    <td>
                        <a href="{{ url('') }}/sign-up">Click to Signup and check!</a> <br>
                        Once you signup with this email you are checking with, will be able to check.
                        Thanks!
                    </td>
                @endif
            </tr>
        </table>

        <br>
        <br>
        Best Regards, <br>
        {{ $appname }}

    </div>

</body>



</html>
