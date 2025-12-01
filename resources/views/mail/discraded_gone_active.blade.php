<!DOCTYPE html>

<html>



<head>

    <title>{{ $appname }}</title>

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



        h1 {

            color: #333;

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

            background-color: #3498db;

            border: none;

            color: #fff;

            cursor: pointer;

            display: inline-block;

            font-size: 16px;

            font-weight: bold;

            padding: 10px 20px;

            text-align: center;

            text-decoration: none;

            transition: background-color 0.3s ease-in-out;

            border-radius: 4px;

        }



        .btn:hover {

            background-color: #2980b9;

        }





        .centered_information {

            /* background: #333; */

            /* color: #fff; */

            font-weight: 600;

            text-align: center;

            display: flex;

            justify-content: center;

            align-items: center;

            max-height: 250px;

            font-size: 2rem;

            padding: 25px;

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

    <center>

        <img src="{{ url('') }}{{ $sitelogo }}">

    </center>

    <h1>Welcome To {{ $appname }}</h1>





    <div class="centered_information">

        Congrats! Your this discarded question '{{ $question_title }}' is back again as a Approved Question. Reason below:

    </div>



    <p>

        {{ $comment }}

    </p>





    <p> Don't waste time.

        <a href="{{ url('') }}/question-controller-dashboard" class="btn btn-primary"> Login soon and check! </a>

    </p>





    Best Regards, <br>

    {{ $appname }}

</body>



</html>

