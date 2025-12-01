<!DOCTYPE html>

<html>



<head>

    <title>Order is Successfully Placed {{ $appname }}</title>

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
            font-weight: 600;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
            max-height: 250px;
            margin: 50px auto;
        }


        .sitelogo_image {
            max-width: 100%;
            height: 300px;
        }

        .capitalize {
            text-transform: capitalize;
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

    <h1>Welcome To{{ $appname }}</h1>



    <div class="centered_information">
        <h3>
            Congratulations <b class="capitalize">{{ $user_full_name }}</b> your payment for <b
                class="capitalize">{{ $package_cost }}</b> which is a <span class="capitalize">{{ $period_type }}</span>
            plan, is successful! Enjoy our service. Your subscription will be recurring for a continous service. You can
            shift to free plan also if u feel. See more details below:
        </h3>
    </div>





    <table>


        <tr>
            <td>Card Holder Name:</td>
            <td>{{ $card_name }}</td>
        </tr>

        <tr>
            <td>Card Number:</td>
            <td>{{ $card_number }}</td>
        </tr>

        <tr>
            <td>Choosed Plan:</td>
            <td>{{ $period_type }}</td>
        </tr>

        <tr>
            <td>Package Name:</td>
            <td>{{ $package_name }}</td>
        </tr>

        <tr>
            <td>Total Cost:</td>
            <td>{{ $package_cost }}</td>
        </tr>

        <tr>
            <td>Total Added Users:</td>
            <td>
                @if ($total_users == 0)
                    N/A
                @else
                    {{ $total_users }}
                @endif
            </td>
        </tr>

        <tr>
            <td>Validate For:</td>
            <td>
                @if ($period_type == 'yearly')
                    Next One Year! Will be recurring then.
                @else
                    Next One Month! Will be recurring then.
                @endif
            </td>
        </tr>

    </table>



    Best Regards, <br>
    {{ $appname }}
</body>



</html>
