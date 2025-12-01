<!DOCTYPE html>
<html>

<head>
    <title>Someone want's to contact {{ $appname }}</title>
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

        <h1>Someone just filled the contact us form from - {{ $appname }}. Review now!</h1>


        <table>
            <tr>
                <td>User Name:</td>
                <td>{{ $req_name }}</td>
            </tr>
            <tr>
                <td>User Work Email:</td>
                <td>{{ $req_email }}</td>
            </tr>
            <tr>
                <td>Organization Name:</td>
                <td>{{ $req_org_name }}</td>
            </tr>
            <tr>
                <td>Role:</td>
                <td>{{ $req_role }}</td>
            </tr>
            <tr>
                <td>No Of Student:</td>
                <td>{{ $req_nameof_student }}</td>
            </tr>
            <tr>
                <td>Phone Number:</td>
                <td>{{ $req_phone_nomber }}</td>
            </tr>
            <tr>
                <td>Description:</td>
                <td>{{ $req_description }}</td>
            </tr>
        </table>

        <br>
        <br>
        Best Regards, <br>
        {{ $appname }}

    </div>

</body>



</html>

