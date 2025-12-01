@extends('userpanel.layout.app')

@section('title')
    Student's Settings Page | {{ $appname }}
@endsection

@section('customcss')
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <link href="/assets/plugins/global/plugins.bundle.css" rel="stylesheet" type="text/css" />
@endsection


@section('content')
    @forelse ($data as $item)
        <div class="main-container">
            <img src="/assets/media/shape/sign-1.svg" class="sign-bg-1" alt="">
            <img src="/assets/media/shape/sign-2.svg" class="sign-bg-2" alt="">
            <img src="/assets/media/shape/sign-3.svg" class="sign-bg-3" alt="">

            <div class="container py-10">
                <div class="d-flex justify-content-end mb-6">
                    <button class="btn btn-primary">Advance</button>
                </div>
                <div class="card mb-4 mb-xl-6">
                    <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                        data-bs-target="#kt_account_notifications" aria-expanded="true"
                        aria-controls="kt_account_notifications">
                        <div class="card-title m-0">
                            <h3 class="fw-bold m-0">Setting</h3>
                        </div>
                    </div>
                    <div id="kt_account_settings_notifications" class="collapse show">
                        <form method="POST" action="/student/update-settings-info">
                            @csrf
                            <div class="card-body border-top px-9 pt-3 pb-4">
                                <div class="table-responsive">
                                    <table class="table table-row-dashed border-gray-300 align-middle gy-6">
                                        <tbody class="fs-6 fw-semibold">
                                            <tr>
                                                <td>Notifications</td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" type="checkbox" value="email"
                                                            id="kt_settings_notification_email" name="notification_status[]"
                                                            @if (in_array('email', json_decode($item->notification_status))) checked="checked" @endif
                                                            data-kt-check="true"
                                                            data-kt-check-target="[data-kt-settings-notification=email]">
                                                        <label class="form-check-label ps-2"
                                                            for="kt_settings_notification_email">Email</label>
                                                    </div>
                                                </td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" type="checkbox" value="phone"
                                                            id="kt_settings_notification_phone" name="notification_status[]"
                                                            @if (in_array('phone', json_decode($item->notification_status))) checked="checked" @endif
                                                            data-kt-check="true"
                                                            data-kt-check-target="[data-kt-settings-notification=phone]">
                                                        <label class="form-check-label ps-2"
                                                            for="kt_settings_notification_phone">Phone</label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Status</td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" name="online_status" type="radio"
                                                            value="online" id="kt_settings_notification_online"
                                                            @if ($item->online_status == 'online') checked="checked" @endif>
                                                        <label class="form-check-label ps-2"
                                                            for="kt_settings_notification_email">Online</label>
                                                    </div>
                                                </td>
                                                <td class="w-125px">
                                                    <div class="form-check form-check-solid">
                                                        <input class="form-check-input" name="online_status" type="radio"
                                                            value="offline" id="kt_settings_notification_offline"
                                                            @if ($item->online_status == 'offline') checked="checked" @endif>
                                                        <label class="form-check-label ps-2"
                                                            for="kt_settings_notification_phone">Offline</label>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer d-flex justify-content-end py-6 px-9">
                                <button type="button"
                                    class="btn btn-light btn-active-light-primary me-2">Discard</button>
                                <button type="submit" class="btn btn-primary px-6">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>


                <div class="card mb-4 mb-xl-6">
                    <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                        data-bs-target="#kt_account_profile_details" aria-expanded="true"
                        aria-controls="kt_account_profile_details">
                        <div class="card-title m-0">
                            <h3 class="fw-bold m-0">Profile Details</h3>
                        </div>
                    </div>
                    <div id="kt_account_settings_profile_details" class="collapse show">
                        <form id="kt_account_profile_details_form" class="form" method="POST"
                            action="/student/update-profile-details">
                            @csrf
                            <div class="card-body border-top p-9">
                                <div class="row mb-6">
                                    <label class="col-lg-7 col-form-label  fw-semibold fs-6">Full Name</label>
                                    <div class="col-lg-5">
                                        <div class="row">
                                            <div class="col-lg-6 fv-row">
                                                <input type="text" name="fname"
                                                    class="form-control form-control-lg form-control-solid mb-3 mb-lg-0"
                                                    placeholder="First name" value="{{ $item->fname }}" />
                                            </div>
                                            <div class="col-lg-6 fv-row">
                                                <input type="text" name="lname"
                                                    class="form-control form-control-lg form-control-solid"
                                                    placeholder="Last name" value="{{ $item->lname }}" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-6">
                                    <label class="col-lg-7 col-form-label  fw-semibold fs-6">Address 1</label>
                                    <div class="col-lg-5 fv-row">
                                        <input type="text" name="address1"
                                            class="form-control form-control-lg form-control-solid"
                                            placeholder="Company name" value="{{ $item->addr1 }}" />
                                    </div>
                                </div>
                                <div class="row mb-6">
                                    <label class="col-lg-7 col-form-label  fw-semibold fs-6">Address 2</label>
                                    <div class="col-lg-5 fv-row">
                                        <input type="text" name="address2"
                                            class="form-control form-control-lg form-control-solid"
                                            placeholder="Company name" value="{{ $item->addr2 }}" />
                                    </div>
                                </div>
                                <div class="row mb-6">
                                    <label class="col-lg-7 col-form-label fw-semibold fs-6">
                                        <span class="">Contact Phone</span>
                                        <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip"
                                            title="Phone number must be active"></i>
                                    </label>
                                    <div class="col-lg-5 fv-row">
                                        <input type="tel" name="phone"
                                            class="form-control form-control-lg form-control-solid"
                                            placeholder="Phone number" value="{{ $item->phone_number }}" />
                                    </div>
                                </div>
                                <div class="row mb-6">
                                    <label class="col-lg-7 col-form-label fw-semibold fs-6">
                                        <span class="">Country</span>
                                        <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip"
                                            title="Country of origination"></i>
                                    </label>
                                    <div class="col-lg-5 fv-row">
                                        <select name="country" aria-label="Select a Country" data-control="select2"
                                            data-placeholder="Select a country..."
                                            class="form-select form-select-solid form-select-lg fw-semibold">
                                            <option value="" disabled>Select a Country...</option>
                                            <option data-kt-flag="flags/afghanistan.svg"
                                                @if ($item->country == 'AF') selected @endif value="AF">
                                                Afghanistan
                                            </option>
                                            <option data-kt-flag="flags/aland-islands.svg"
                                                @if ($item->country == 'AX') selected @endif value="AX">Aland
                                                Islands
                                            </option>
                                            <option data-kt-flag="flags/albania.svg"
                                                @if ($item->country == 'AL') selected @endif value="AL">Albania
                                            </option>
                                            <option data-kt-flag="flags/algeria.svg"
                                                @if ($item->country == 'DZ') selected @endif value="DZ">Algeria
                                            </option>
                                            <option data-kt-flag="flags/american-samoa.svg"
                                                @if ($item->country == 'AS') selected @endif value="AS">American
                                                Samoa
                                            </option>
                                            <option data-kt-flag="flags/andorra.svg"
                                                @if ($item->country == 'AD') selected @endif value="AD">Andorra
                                            </option>
                                            <option data-kt-flag="flags/angola.svg"
                                                @if ($item->country == 'AO') selected @endif value="AO">Angola
                                            </option>
                                            <option data-kt-flag="flags/anguilla.svg"
                                                @if ($item->country == 'AI') selected @endif value="AI">Anguilla
                                            </option>
                                            <option data-kt-flag="flags/antigua-and-barbuda.svg"
                                                @if ($item->country == 'AG') selected @endif value="AG">Antigua
                                                and
                                                Barbuda</option>
                                            <option data-kt-flag="flags/argentina.svg"
                                                @if ($item->country == 'AR') selected @endif value="AR">
                                                Argentina</option>
                                            <option data-kt-flag="flags/armenia.svg"
                                                @if ($item->country == 'AM') selected @endif value="AM">Armenia
                                            </option>
                                            <option data-kt-flag="flags/aruba.svg"
                                                @if ($item->country == 'AW') selected @endif value="AW">Aruba
                                            </option>
                                            <option data-kt-flag="flags/australia.svg"
                                                @if ($item->country == 'AU') selected @endif value="AU">
                                                Australia</option>
                                            <option data-kt-flag="flags/austria.svg"
                                                @if ($item->country == 'AT') selected @endif value="AT">Austria
                                            </option>
                                            <option data-kt-flag="flags/azerbaijan.svg"
                                                @if ($item->country == 'AZ') selected @endif value="AZ">
                                                Azerbaijan</option>
                                            <option data-kt-flag="flags/bahamas.svg"
                                                @if ($item->country == 'BS') selected @endif value="BS">Bahamas
                                            </option>
                                            <option data-kt-flag="flags/bahrain.svg"
                                                @if ($item->country == 'BH') selected @endif value="BH">Bahrain
                                            </option>
                                            <option data-kt-flag="flags/bangladesh.svg"
                                                @if ($item->country == 'BD') selected @endif value="BD">
                                                Bangladesh</option>
                                            <option data-kt-flag="flags/barbados.svg"
                                                @if ($item->country == 'BB') selected @endif value="BB">Barbados
                                            </option>
                                            <option data-kt-flag="flags/belarus.svg"
                                                @if ($item->country == 'BY') selected @endif value="BY">Belarus
                                            </option>
                                            <option data-kt-flag="flags/belgium.svg"
                                                @if ($item->country == 'BE') selected @endif value="BE">Belgium
                                            </option>
                                            <option data-kt-flag="flags/belize.svg"
                                                @if ($item->country == 'BZ') selected @endif value="BZ">Belize
                                            </option>
                                            <option data-kt-flag="flags/benin.svg"
                                                @if ($item->country == 'BJ') selected @endif value="BJ">Benin
                                            </option>
                                            <option data-kt-flag="flags/bermuda.svg"
                                                @if ($item->country == 'BM') selected @endif value="BM">Bermuda
                                            </option>
                                            <option data-kt-flag="flags/bhutan.svg"
                                                @if ($item->country == 'BT') selected @endif value="BT">Bhutan
                                            </option>
                                            <option data-kt-flag="flags/bolivia.svg"
                                                @if ($item->country == 'BO') selected @endif value="BO">Bolivia,
                                                Plurinational
                                                State of</option>
                                            <option data-kt-flag="flags/bonaire.svg"
                                                @if ($item->country == 'BQ') selected @endif value="BQ">Bonaire,
                                                Sint
                                                Eustatius
                                                and Saba</option>
                                            <option data-kt-flag="flags/bosnia-and-herzegovina.svg"
                                                @if ($item->country == 'BA') selected @endif value="BA">Bosnia
                                                and
                                                Herzegovina</option>
                                            <option data-kt-flag="flags/botswana.svg"
                                                @if ($item->country == 'BW') selected @endif value="BW">Botswana
                                            </option>
                                            <option data-kt-flag="flags/brazil.svg"
                                                @if ($item->country == 'BR') selected @endif value="BR">Brazil
                                            </option>
                                            <option data-kt-flag="flags/british-indian-ocean-territory.svg"
                                                @if ($item->country == 'IO') selected @endif value="IO">
                                                British Indian Ocean Territory</option>
                                            <option data-kt-flag="flags/brunei.svg"
                                                @if ($item->country == 'BN') selected @endif value="BN">Brunei
                                                Darussalam
                                            </option>
                                            <option data-kt-flag="flags/bulgaria.svg"
                                                @if ($item->country == 'BG') selected @endif value="BG">Bulgaria
                                            </option>
                                            <option data-kt-flag="flags/burkina-faso.svg"
                                                @if ($item->country == 'BF') selected @endif value="BF">Burkina
                                                Faso
                                            </option>
                                            <option data-kt-flag="flags/burundi.svg"
                                                @if ($item->country == 'BI') selected @endif value="BI">Burundi
                                            </option>
                                            <option data-kt-flag="flags/cambodia.svg"
                                                @if ($item->country == 'KH') selected @endif value="KH">Cambodia
                                            </option>
                                            <option data-kt-flag="flags/cameroon.svg"
                                                @if ($item->country == 'CM') selected @endif value="CM">Cameroon
                                            </option>
                                            <option data-kt-flag="flags/canada.svg"
                                                @if ($item->country == 'CA') selected @endif value="CA">Canada
                                            </option>
                                            <option data-kt-flag="flags/cape-verde.svg"
                                                @if ($item->country == 'CV') selected @endif value="CV">Cape
                                                Verde</option>
                                            <option data-kt-flag="flags/cayman-islands.svg"
                                                @if ($item->country == 'KY') selected @endif value="KY">Cayman
                                                Islands
                                            </option>
                                            <option data-kt-flag="flags/central-african-republic.svg"
                                                @if ($item->country == 'CF') selected @endif value="CF">
                                                Central
                                                African Republic</option>
                                            <option data-kt-flag="flags/chad.svg"
                                                @if ($item->country == 'TD') selected @endif value="TD">Chad
                                            </option>
                                            <option data-kt-flag="flags/chile.svg"
                                                @if ($item->country == 'CL') selected @endif value="CL">Chile
                                            </option>
                                            <option data-kt-flag="flags/china.svg"
                                                @if ($item->country == 'CN') selected @endif value="CN">China
                                            </option>
                                            <option data-kt-flag="flags/christmas-island.svg"
                                                @if ($item->country == 'CX') selected @endif value="CX">
                                                Christmas
                                                Island
                                            </option>
                                            <option data-kt-flag="flags/cocos-island.svg"
                                                @if ($item->country == 'CC') selected @endif value="CC">Cocos
                                                (Keeling)
                                                Islands</option>
                                            <option data-kt-flag="flags/colombia.svg"
                                                @if ($item->country == 'CO') selected @endif value="CO">Colombia
                                            </option>
                                            <option data-kt-flag="flags/comoros.svg"
                                                @if ($item->country == 'KM') selected @endif value="KM">Comoros
                                            </option>
                                            <option data-kt-flag="flags/cook-islands.svg"
                                                @if ($item->country == 'CK') selected @endif value="CK">Cook
                                                Islands
                                            </option>
                                            <option data-kt-flag="flags/costa-rica.svg"
                                                @if ($item->country == 'CR') selected @endif value="CR">Costa
                                                Rica</option>
                                            <option data-kt-flag="flags/ivory-coast.svg"
                                                @if ($item->country == 'CI') selected @endif value="CI">Côte
                                                d'Ivoire
                                            </option>
                                            <option data-kt-flag="flags/croatia.svg"
                                                @if ($item->country == 'HR') selected @endif value="HR">Croatia
                                            </option>
                                            <option data-kt-flag="flags/cuba.svg"
                                                @if ($item->country == 'CU') selected @endif value="CU">Cuba
                                            </option>
                                            <option data-kt-flag="flags/curacao.svg"
                                                @if ($item->country == 'CW') selected @endif value="CW">Curaçao
                                            </option>
                                            <option data-kt-flag="flags/czech-republic.svg"
                                                @if ($item->country == 'CZ') selected @endif value="CZ">Czech
                                                Republic
                                            </option>
                                            <option data-kt-flag="flags/denmark.svg"
                                                @if ($item->country == 'DK') selected @endif value="DK">Denmark
                                            </option>
                                            <option data-kt-flag="flags/djibouti.svg"
                                                @if ($item->country == 'DJ') selected @endif value="DJ">Djibouti
                                            </option>
                                            <option data-kt-flag="flags/dominica.svg"
                                                @if ($item->country == 'DM') selected @endif value="DM">Dominica
                                            </option>
                                            <option data-kt-flag="flags/dominican-republic.svg"
                                                @if ($item->country == 'DO') selected @endif value="DO">
                                                Dominican
                                                Republic</option>
                                            <option data-kt-flag="flags/ecuador.svg"
                                                @if ($item->country == 'EC') selected @endif value="EC">Ecuador
                                            </option>
                                            <option data-kt-flag="flags/egypt.svg"
                                                @if ($item->country == 'EG') selected @endif value="EG">Egypt
                                            </option>
                                            <option data-kt-flag="flags/el-salvador.svg"
                                                @if ($item->country == 'SV') selected @endif value="SV">El
                                                Salvador
                                            </option>
                                            <option data-kt-flag="flags/equatorial-guinea.svg"
                                                @if ($item->country == 'GQ') selected @endif value="GQ">
                                                Equatorial
                                                Guinea</option>
                                            <option data-kt-flag="flags/eritrea.svg"
                                                @if ($item->country == 'ER') selected @endif value="ER">Eritrea
                                            </option>
                                            <option data-kt-flag="flags/estonia.svg"
                                                @if ($item->country == 'EE') selected @endif value="EE">Estonia
                                            </option>
                                            <option data-kt-flag="flags/ethiopia.svg"
                                                @if ($item->country == 'ET') selected @endif value="ET">Ethiopia
                                            </option>
                                            <option data-kt-flag="flags/falkland-islands.svg"
                                                @if ($item->country == 'FK') selected @endif value="FK">Falkland
                                                Islands
                                                (Malvinas)
                                            </option>
                                            <option data-kt-flag="flags/fiji.svg"
                                                @if ($item->country == 'FJ') selected @endif value="FJ">Fiji
                                            </option>
                                            <option data-kt-flag="flags/finland.svg"
                                                @if ($item->country == 'FI') selected @endif value="FI">Finland
                                            </option>
                                            <option data-kt-flag="flags/france.svg"
                                                @if ($item->country == 'FR') selected @endif value="FR">France
                                            </option>
                                            <option data-kt-flag="flags/french-polynesia.svg"
                                                @if ($item->country == 'PF') selected @endif value="PF">French
                                                Polynesia
                                            </option>
                                            <option data-kt-flag="flags/gabon.svg"
                                                @if ($item->country == 'GA') selected @endif value="GA">Gabon
                                            </option>
                                            <option data-kt-flag="flags/gambia.svg"
                                                @if ($item->country == 'GM') selected @endif value="GM">Gambia
                                            </option>
                                            <option data-kt-flag="flags/georgia.svg"
                                                @if ($item->country == 'GE') selected @endif value="GE">Georgia
                                            </option>
                                            <option data-kt-flag="flags/germany.svg"
                                                @if ($item->country == 'DE') selected @endif value="DE">Germany
                                            </option>
                                            <option data-kt-flag="flags/ghana.svg"
                                                @if ($item->country == 'GH') selected @endif value="GH">Ghana
                                            </option>
                                            <option data-kt-flag="flags/gibraltar.svg"
                                                @if ($item->country == 'GI') selected @endif value="GI">
                                                Gibraltar</option>
                                            <option data-kt-flag="flags/greece.svg"
                                                @if ($item->country == 'GR') selected @endif value="GR">Greece
                                            </option>
                                            <option data-kt-flag="flags/greenland.svg"
                                                @if ($item->country == 'GL') selected @endif value="GL">
                                                Greenland</option>
                                            <option data-kt-flag="flags/grenada.svg"
                                                @if ($item->country == 'GD') selected @endif value="GD">Grenada
                                            </option>
                                            <option data-kt-flag="flags/guam.svg"
                                                @if ($item->country == 'GU') selected @endif value="GU">Guam
                                            </option>
                                            <option data-kt-flag="flags/guatemala.svg"
                                                @if ($item->country == 'GT') selected @endif value="GT">
                                                Guatemala</option>
                                            <option data-kt-flag="flags/guernsey.svg"
                                                @if ($item->country == 'GG') selected @endif value="GG">Guernsey
                                            </option>
                                            <option data-kt-flag="flags/guinea.svg"
                                                @if ($item->country == 'GN') selected @endif value="GN">Guinea
                                            </option>
                                            <option data-kt-flag="flags/guinea-bissau.svg"
                                                @if ($item->country == 'GW') selected @endif value="GW">
                                                Guinea-Bissau
                                            </option>
                                            <option data-kt-flag="flags/haiti.svg"
                                                @if ($item->country == 'HT') selected @endif value="HT">Haiti
                                            </option>
                                            <option data-kt-flag="flags/vatican-city.svg"
                                                @if ($item->country == 'VA') selected @endif value="VA">Holy See
                                                (Vatican
                                                City State)</option>
                                            <option data-kt-flag="flags/honduras.svg"
                                                @if ($item->country == 'HN') selected @endif value="HN">Honduras
                                            </option>
                                            <option data-kt-flag="flags/hong-kong.svg"
                                                @if ($item->country == 'HK') selected @endif value="HK">Hong
                                                Kong</option>
                                            <option data-kt-flag="flags/hungary.svg"
                                                @if ($item->country == 'HU') selected @endif value="HU">Hungary
                                            </option>
                                            <option data-kt-flag="flags/iceland.svg"
                                                @if ($item->country == 'IS') selected @endif value="IS">Iceland
                                            </option>
                                            <option data-kt-flag="flags/india.svg"
                                                @if ($item->country == 'IN') selected @endif value="IN">India
                                            </option>
                                            <option data-kt-flag="flags/indonesia.svg"
                                                @if ($item->country == 'ID') selected @endif value="ID">
                                                Indonesia</option>
                                            <option data-kt-flag="flags/iran.svg"
                                                @if ($item->country == 'IR') selected @endif value="IR">Iran,
                                                Islamic Republic of
                                            </option>
                                            <option data-kt-flag="flags/iraq.svg"
                                                @if ($item->country == 'IQ') selected @endif value="IQ">Iraq
                                            </option>
                                            <option data-kt-flag="flags/ireland.svg"
                                                @if ($item->country == 'IE') selected @endif value="IE">
                                                Ireland</option>
                                            <option data-kt-flag="flags/isle-of-man.svg"
                                                @if ($item->country == 'IM') selected @endif value="IM">Isle
                                                of Man
                                            </option>
                                            <option data-kt-flag="flags/israel.svg"
                                                @if ($item->country == 'IL') selected @endif value="IL">Israel
                                            </option>
                                            <option data-kt-flag="flags/italy.svg"
                                                @if ($item->country == 'IT') selected @endif value="IT">Italy
                                            </option>
                                            <option data-kt-flag="flags/jamaica.svg"
                                                @if ($item->country == 'JM') selected @endif value="JM">
                                                Jamaica</option>
                                            <option data-kt-flag="flags/japan.svg"
                                                @if ($item->country == 'JP') selected @endif value="JP">Japan
                                            </option>
                                            <option data-kt-flag="flags/jersey.svg"
                                                @if ($item->country == 'JE') selected @endif value="JE">Jersey
                                            </option>
                                            <option data-kt-flag="flags/jordan.svg"
                                                @if ($item->country == 'JO') selected @endif value="JO">Jordan
                                            </option>
                                            <option data-kt-flag="flags/kazakhstan.svg"
                                                @if ($item->country == 'KZ') selected @endif value="KZ">
                                                Kazakhstan</option>
                                            <option data-kt-flag="flags/kenya.svg"
                                                @if ($item->country == 'KE') selected @endif value="KE">Kenya
                                            </option>
                                            <option data-kt-flag="flags/kiribati.svg"
                                                @if ($item->country == 'KI') selected @endif value="KI">
                                                Kiribati</option>
                                            <option data-kt-flag="flags/north-korea.svg"
                                                @if ($item->country == 'KP') selected @endif value="KP">Korea,
                                                Democratic
                                                People's Republic of</option>
                                            <option data-kt-flag="flags/kuwait.svg"
                                                @if ($item->country == 'KW') selected @endif value="KW">Kuwait
                                            </option>
                                            <option data-kt-flag="flags/kyrgyzstan.svg"
                                                @if ($item->country == 'KG') selected @endif value="KG">
                                                Kyrgyzstan</option>
                                            <option data-kt-flag="flags/laos.svg"
                                                @if ($item->country == 'LA') selected @endif value="LA">Lao
                                                People's Democratic
                                                Republic</option>
                                            <option data-kt-flag="flags/latvia.svg"
                                                @if ($item->country == 'LV') selected @endif value="LV">Latvia
                                            </option>
                                            <option data-kt-flag="flags/lebanon.svg"
                                                @if ($item->country == 'LB') selected @endif value="LB">
                                                Lebanon</option>
                                            <option data-kt-flag="flags/lesotho.svg"
                                                @if ($item->country == 'LS') selected @endif value="LS">
                                                Lesotho</option>
                                            <option data-kt-flag="flags/liberia.svg"
                                                @if ($item->country == 'LR') selected @endif value="LR">
                                                Liberia</option>
                                            <option data-kt-flag="flags/libya.svg"
                                                @if ($item->country == 'LY') selected @endif value="LY">Libya
                                            </option>
                                            <option data-kt-flag="flags/liechtenstein.svg"
                                                @if ($item->country == 'LI') selected @endif value="LI">
                                                Liechtenstein
                                            </option>
                                            <option data-kt-flag="flags/lithuania.svg"
                                                @if ($item->country == 'LT') selected @endif value="LT">
                                                Lithuania</option>
                                            <option data-kt-flag="flags/luxembourg.svg"
                                                @if ($item->country == 'LU') selected @endif value="LU">
                                                Luxembourg</option>
                                            <option data-kt-flag="flags/macao.svg"
                                                @if ($item->country == 'MO') selected @endif value="MO">Macao
                                            </option>
                                            <option data-kt-flag="flags/madagascar.svg"
                                                @if ($item->country == 'MG') selected @endif value="MG">
                                                Madagascar</option>
                                            <option data-kt-flag="flags/malawi.svg"
                                                @if ($item->country == 'MW') selected @endif value="MW">Malawi
                                            </option>
                                            <option data-kt-flag="flags/malaysia.svg"
                                                @if ($item->country == 'MY') selected @endif value="MY">
                                                Malaysia</option>
                                            <option data-kt-flag="flags/maldives.svg"
                                                @if ($item->country == 'MV') selected @endif value="MV">
                                                Maldives</option>
                                            <option data-kt-flag="flags/mali.svg"
                                                @if ($item->country == 'ML') selected @endif value="ML">Mali
                                            </option>
                                            <option data-kt-flag="flags/malta.svg"
                                                @if ($item->country == 'MT') selected @endif value="MT">Malta
                                            </option>
                                            <option data-kt-flag="flags/marshall-island.svg"
                                                @if ($item->country == 'MH') selected @endif value="MH">
                                                Marshall
                                                Islands
                                            </option>
                                            <option data-kt-flag="flags/martinique.svg"
                                                @if ($item->country == 'MQ') selected @endif value="MQ">
                                                Martinique</option>
                                            <option data-kt-flag="flags/mauritania.svg"
                                                @if ($item->country == 'MR') selected @endif value="MR">
                                                Mauritania</option>
                                            <option data-kt-flag="flags/mauritius.svg"
                                                @if ($item->country == 'MU') selected @endif value="MU">
                                                Mauritius</option>
                                            <option data-kt-flag="flags/mexico.svg"
                                                @if ($item->country == 'MX') selected @endif value="MX">Mexico
                                            </option>
                                            <option data-kt-flag="flags/micronesia.svg"
                                                @if ($item->country == 'FM') selected @endif value="FM">
                                                Micronesia,
                                                Federated
                                                States of</option>
                                            <option data-kt-flag="flags/moldova.svg"
                                                @if ($item->country == 'MD') selected @endif value="MD">
                                                Moldova, Republic of
                                            </option>
                                            <option data-kt-flag="flags/monaco.svg"
                                                @if ($item->country == 'MC') selected @endif value="MC">Monaco
                                            </option>
                                            <option data-kt-flag="flags/mongolia.svg"
                                                @if ($item->country == 'MN') selected @endif value="MN">
                                                Mongolia</option>
                                            <option data-kt-flag="flags/montenegro.svg"
                                                @if ($item->country == 'ME') selected @endif value="ME">
                                                Montenegro</option>
                                            <option data-kt-flag="flags/montserrat.svg"
                                                @if ($item->country == 'MS') selected @endif value="MS">
                                                Montserrat</option>
                                            <option data-kt-flag="flags/morocco.svg"
                                                @if ($item->country == 'MA') selected @endif value="MA">
                                                Morocco</option>
                                            <option data-kt-flag="flags/mozambique.svg"
                                                @if ($item->country == 'MZ') selected @endif value="MZ">
                                                Mozambique</option>
                                            <option data-kt-flag="flags/myanmar.svg"
                                                @if ($item->country == 'MM') selected @endif value="MM">
                                                Myanmar</option>
                                            <option data-kt-flag="flags/namibia.svg"
                                                @if ($item->country == 'NA') selected @endif value="NA">
                                                Namibia</option>
                                            <option data-kt-flag="flags/nauru.svg"
                                                @if ($item->country == 'NR') selected @endif value="NR">Nauru
                                            </option>
                                            <option data-kt-flag="flags/nepal.svg"
                                                @if ($item->country == 'NP') selected @endif value="NP">Nepal
                                            </option>
                                            <option data-kt-flag="flags/netherlands.svg"
                                                @if ($item->country == 'NL') selected @endif value="NL">
                                                Netherlands
                                            </option>
                                            <option data-kt-flag="flags/new-zealand.svg"
                                                @if ($item->country == 'NZ') selected @endif value="NZ">New
                                                Zealand
                                            </option>
                                            <option data-kt-flag="flags/nicaragua.svg"
                                                @if ($item->country == 'NI') selected @endif value="NI">
                                                Nicaragua</option>
                                            <option data-kt-flag="flags/niger.svg"
                                                @if ($item->country == 'NE') selected @endif value="NE">Niger
                                            </option>
                                            <option data-kt-flag="flags/nigeria.svg"
                                                @if ($item->country == 'NG') selected @endif value="NG">
                                                Nigeria</option>
                                            <option data-kt-flag="flags/niue.svg"
                                                @if ($item->country == 'NU') selected @endif value="NU">Niue
                                            </option>
                                            <option data-kt-flag="flags/norfolk-island.svg"
                                                @if ($item->country == 'NF') selected @endif value="NF">
                                                Norfolk Island
                                            </option>
                                            <option data-kt-flag="flags/northern-mariana-islands.svg"
                                                @if ($item->country == 'MP') selected @endif value="MP">
                                                Northern
                                                Mariana Islands</option>
                                            <option data-kt-flag="flags/norway.svg"
                                                @if ($item->country == 'NO') selected @endif value="NO">Norway
                                            </option>
                                            <option data-kt-flag="flags/oman.svg"
                                                @if ($item->country == 'OM') selected @endif value="OM">Oman
                                            </option>
                                            <option data-kt-flag="flags/pakistan.svg"
                                                @if ($item->country == 'PK') selected @endif value="PK">
                                                Pakistan</option>
                                            <option data-kt-flag="flags/palau.svg"
                                                @if ($item->country == 'PW') selected @endif value="PW">Palau
                                            </option>
                                            <option data-kt-flag="flags/palestine.svg"
                                                @if ($item->country == 'PS') selected @endif value="PS">
                                                Palestinian
                                                Territory,
                                                Occupied</option>
                                            <option data-kt-flag="flags/panama.svg"
                                                @if ($item->country == 'PA') selected @endif value="PA">Panama
                                            </option>
                                            <option data-kt-flag="flags/papua-new-guinea.svg"
                                                @if ($item->country == 'PG') selected @endif value="PG">Papua
                                                New
                                                Guinea
                                            </option>
                                            <option data-kt-flag="flags/paraguay.svg"
                                                @if ($item->country == 'PY') selected @endif value="PY">
                                                Paraguay</option>
                                            <option data-kt-flag="flags/peru.svg"
                                                @if ($item->country == 'PE') selected @endif value="PE">Peru
                                            </option>
                                            <option data-kt-flag="flags/philippines.svg"
                                                @if ($item->country == 'PH') selected @endif value="PH">
                                                Philippines
                                            </option>
                                            <option data-kt-flag="flags/poland.svg"
                                                @if ($item->country == 'PL') selected @endif value="PL">Poland
                                            </option>
                                            <option data-kt-flag="flags/portugal.svg"
                                                @if ($item->country == 'PT') selected @endif value="PT">
                                                Portugal</option>
                                            <option data-kt-flag="flags/puerto-rico.svg"
                                                @if ($item->country == 'PR') selected @endif value="PR">Puerto
                                                Rico
                                            </option>
                                            <option data-kt-flag="flags/qatar.svg"
                                                @if ($item->country == 'QA') selected @endif value="QA">Qatar
                                            </option>
                                            <option data-kt-flag="flags/romania.svg"
                                                @if ($item->country == 'RO') selected @endif value="RO">
                                                Romania</option>
                                            <option data-kt-flag="flags/russia.svg"
                                                @if ($item->country == 'RU') selected @endif value="RU">
                                                Russian Federation
                                            </option>
                                            <option data-kt-flag="flags/rwanda.svg"
                                                @if ($item->country == 'RW') selected @endif value="RW">Rwanda
                                            </option>
                                            <option data-kt-flag="flags/st-barts.svg"
                                                @if ($item->country == 'BL') selected @endif value="BL">Saint
                                                Barthélemy
                                            </option>
                                            <option data-kt-flag="flags/saint-kitts-and-nevis.svg"
                                                @if ($item->country == 'KN') selected @endif value="KN">Saint
                                                Kitts
                                                and Nevis</option>
                                            <option data-kt-flag="flags/st-lucia.svg"
                                                @if ($item->country == 'LC') selected @endif value="LC">Saint
                                                Lucia</option>
                                            <option data-kt-flag="flags/sint-maarten.svg"
                                                @if ($item->country == 'MF') selected @endif value="MF">Saint
                                                Martin
                                                (French
                                                part)</option>
                                            <option data-kt-flag="flags/st-vincent-and-the-grenadines.svg"
                                                @if ($item->country == 'VC') selected @endif value="VC">
                                                Saint Vincent and the Grenadines</option>
                                            <option data-kt-flag="flags/samoa.svg"
                                                @if ($item->country == 'WS') selected @endif value="WS">Samoa
                                            </option>
                                            <option data-kt-flag="flags/san-marino.svg"
                                                @if ($item->country == 'SM') selected @endif value="SM">San
                                                Marino</option>
                                            <option data-kt-flag="flags/sao-tome-and-prince.svg"
                                                @if ($item->country == 'ST') selected @endif value="ST">Sao
                                                Tome
                                                and
                                                Principe</option>
                                            <option data-kt-flag="flags/saudi-arabia.svg"
                                                @if ($item->country == 'SA') selected @endif value="SA">Saudi
                                                Arabia
                                            </option>
                                            <option data-kt-flag="flags/senegal.svg"
                                                @if ($item->country == 'SN') selected @endif value="SN">
                                                Senegal</option>
                                            <option data-kt-flag="flags/serbia.svg"
                                                @if ($item->country == 'RS') selected @endif value="RS">Serbia
                                            </option>
                                            <option data-kt-flag="flags/seychelles.svg"
                                                @if ($item->country == 'SC') selected @endif value="SC">
                                                Seychelles</option>
                                            <option data-kt-flag="flags/sierra-leone.svg"
                                                @if ($item->country == 'SL') selected @endif value="SL">Sierra
                                                Leone
                                            </option>
                                            <option data-kt-flag="flags/singapore.svg"
                                                @if ($item->country == 'SG') selected @endif value="SG">
                                                Singapore</option>
                                            <option data-kt-flag="flags/sint-maarten.svg"
                                                @if ($item->country == 'SX') selected @endif value="SX">Sint
                                                Maarten
                                                (Dutch
                                                part)</option>
                                            <option data-kt-flag="flags/slovakia.svg"
                                                @if ($item->country == 'SK') selected @endif value="SK">
                                                Slovakia</option>
                                            <option data-kt-flag="flags/slovenia.svg"
                                                @if ($item->country == 'SI') selected @endif value="SI">
                                                Slovenia</option>
                                            <option data-kt-flag="flags/solomon-islands.svg"
                                                @if ($item->country == 'SB') selected @endif value="SB">
                                                Solomon
                                                Islands
                                            </option>
                                            <option data-kt-flag="flags/somalia.svg"
                                                @if ($item->country == 'SO') selected @endif value="SO">
                                                Somalia</option>
                                            <option data-kt-flag="flags/south-africa.svg"
                                                @if ($item->country == 'ZA') selected @endif value="ZA">South
                                                Africa
                                            </option>
                                            <option data-kt-flag="flags/south-korea.svg"
                                                @if ($item->country == 'KR') selected @endif value="KR">South
                                                Korea
                                            </option>
                                            <option data-kt-flag="flags/south-sudan.svg"
                                                @if ($item->country == 'SS') selected @endif value="SS">South
                                                Sudan
                                            </option>
                                            <option data-kt-flag="flags/spain.svg"
                                                @if ($item->country == 'ES') selected @endif value="ES">Spain
                                            </option>
                                            <option data-kt-flag="flags/sri-lanka.svg"
                                                @if ($item->country == 'LK') selected @endif value="LK">Sri
                                                Lanka</option>
                                            <option data-kt-flag="flags/sudan.svg"
                                                @if ($item->country == 'SD') selected @endif value="SD">Sudan
                                            </option>
                                            <option data-kt-flag="flags/suriname.svg"
                                                @if ($item->country == 'SR') selected @endif value="SR">
                                                Suriname</option>
                                            <option data-kt-flag="flags/swaziland.svg"
                                                @if ($item->country == 'SZ') selected @endif value="SZ">
                                                Swaziland</option>
                                            <option data-kt-flag="flags/sweden.svg"
                                                @if ($item->country == 'SE') selected @endif value="SE">Sweden
                                            </option>
                                            <option data-kt-flag="flags/switzerland.svg"
                                                @if ($item->country == 'CH') selected @endif value="CH">
                                                Switzerland
                                            </option>
                                            <option data-kt-flag="flags/syria.svg"
                                                @if ($item->country == 'SY') selected @endif value="SY">Syrian
                                                Arab Republic
                                            </option>
                                            <option data-kt-flag="flags/taiwan.svg"
                                                @if ($item->country == 'TW') selected @endif value="TW">
                                                Taiwan, Province of
                                                China
                                            </option>
                                            <option data-kt-flag="flags/tajikistan.svg"
                                                @if ($item->country == 'TJ') selected @endif value="TJ">
                                                Tajikistan</option>
                                            <option data-kt-flag="flags/tanzania.svg"
                                                @if ($item->country == 'TZ') selected @endif value="TZ">
                                                Tanzania, United
                                                Republic
                                                of</option>
                                            <option data-kt-flag="flags/thailand.svg"
                                                @if ($item->country == 'TH') selected @endif value="TH">
                                                Thailand</option>
                                            <option data-kt-flag="flags/togo.svg"
                                                @if ($item->country == 'TG') selected @endif value="TG">Togo
                                            </option>
                                            <option data-kt-flag="flags/tokelau.svg"
                                                @if ($item->country == 'TK') selected @endif value="TK">
                                                Tokelau</option>
                                            <option data-kt-flag="flags/tonga.svg"
                                                @if ($item->country == 'TO') selected @endif value="TO">Tonga
                                            </option>
                                            <option data-kt-flag="flags/trinidad-and-tobago.svg"
                                                @if ($item->country == 'TT') selected @endif value="TT">
                                                Trinidad
                                                and
                                                Tobago</option>
                                            <option data-kt-flag="flags/tunisia.svg"
                                                @if ($item->country == 'TN') selected @endif value="TN">
                                                Tunisia</option>
                                            <option data-kt-flag="flags/turkey.svg"
                                                @if ($item->country == 'TR') selected @endif value="TR">Turkey
                                            </option>
                                            <option data-kt-flag="flags/turkmenistan.svg"
                                                @if ($item->country == 'TM') selected @endif value="TM">
                                                Turkmenistan
                                            </option>
                                            <option data-kt-flag="flags/turks-and-caicos.svg"
                                                @if ($item->country == 'TC') selected @endif value="TC">Turks
                                                and
                                                Caicos
                                                Islands</option>
                                            <option data-kt-flag="flags/tuvalu.svg"
                                                @if ($item->country == 'TV') selected @endif value="TV">Tuvalu
                                            </option>
                                            <option data-kt-flag="flags/uganda.svg"
                                                @if ($item->country == 'UG') selected @endif value="UG">Uganda
                                            </option>
                                            <option data-kt-flag="flags/ukraine.svg"
                                                @if ($item->country == 'UA') selected @endif value="UA">
                                                Ukraine</option>
                                            <option data-kt-flag="flags/united-arab-emirates.svg"
                                                @if ($item->country == 'AE') selected @endif value="AE">United
                                                Arab
                                                Emirates</option>
                                            <option data-kt-flag="flags/united-kingdom.svg"
                                                @if ($item->country == 'GB') selected @endif value="GB">United
                                                Kingdom
                                            </option>
                                            <option data-kt-flag="flags/united-states.svg"
                                                @if ($item->country == 'US') selected @endif value="US">United
                                                States
                                            </option>
                                            <option data-kt-flag="flags/uruguay.svg"
                                                @if ($item->country == 'UY') selected @endif value="UY">
                                                Uruguay</option>
                                            <option data-kt-flag="flags/uzbekistan.svg"
                                                @if ($item->country == 'UZ') selected @endif value="UZ">
                                                Uzbekistan</option>
                                            <option data-kt-flag="flags/vanuatu.svg"
                                                @if ($item->country == 'VU') selected @endif value="VU">
                                                Vanuatu</option>
                                            <option data-kt-flag="flags/venezuela.svg"
                                                @if ($item->country == 'VE') selected @endif value="VE">
                                                Venezuela,
                                                Bolivarian
                                                Republic of</option>
                                            <option data-kt-flag="flags/vietnam.svg"
                                                @if ($item->country == 'VN') selected @endif value="VN">
                                                Vietnam</option>
                                            <option data-kt-flag="flags/virgin-islands.svg"
                                                @if ($item->country == 'VI') selected @endif value="VI">Virgin
                                                Islands
                                            </option>
                                            <option data-kt-flag="flags/yemen.svg"
                                                @if ($item->country == 'YE') selected @endif value="YE">Yemen
                                            </option>
                                            <option data-kt-flag="flags/zambia.svg"
                                                @if ($item->country == 'ZM') selected @endif value="ZM">Zambia
                                            </option>
                                            <option data-kt-flag="flags/zimbabwe.svg"
                                                @if ($item->country == 'ZW') selected @endif value="ZW">
                                                Zimbabwe</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-6">
                                    <label class="col-lg-7 col-form-label  fw-semibold fs-6">Language</label>
                                    <div class="col-lg-5 fv-row">
                                        <select name="language" aria-label="Select a Language" data-control="select2"
                                            data-placeholder="Select a language..."
                                            class="form-select form-select-solid form-select-lg">
                                            <option value="" disabled>Select a Language...</option>
                                            <option data-kt-flag="flags/indonesia.svg"
                                                @if ($item->language == 'id') selected @endif value="id">Bahasa
                                                Indonesia -
                                                Indonesian</option>
                                            <option data-kt-flag="flags/malaysia.svg"
                                                @if ($item->language == 'msa') selected @endif value="msa">Bahasa
                                                Melayu - Malay
                                            </option>
                                            <option data-kt-flag="flags/canada.svg"
                                                @if ($item->language == 'ca') selected @endif value="ca">Català
                                                - Catalan
                                            </option>
                                            <option data-kt-flag="flags/czech-republic.svg"
                                                @if ($item->language == 'cs') selected @endif value="cs">
                                                Čeština - Czech
                                            </option>
                                            <option data-kt-flag="flags/netherlands.svg"
                                                @if ($item->language == 'da') selected @endif value="da">Dansk
                                                - Danish
                                            </option>
                                            <option data-kt-flag="flags/germany.svg"
                                                @if ($item->language == 'de') selected @endif value="de">
                                                Deutsch - German
                                            </option>
                                            <option data-kt-flag="flags/united-kingdom.svg"
                                                @if ($item->language == 'en') selected @endif value="en">
                                                English
                                            </option>
                                            <option data-kt-flag="flags/united-kingdom.svg"
                                                @if ($item->language == 'en') selected @endif value="en-gb">
                                                English UK -
                                                British English</option>
                                            <option data-kt-flag="flags/spain.svg"
                                                @if ($item->language == 'es') selected @endif value="es">
                                                Español - Spanish
                                            </option>
                                            <option data-kt-flag="flags/philippines.svg"
                                                @if ($item->language == 'fil') selected @endif value="fil">
                                                Filipino</option>
                                            <option data-kt-flag="flags/france.svg"
                                                @if ($item->language == 'fr') selected @endif value="fr">
                                                Français - French
                                            </option>
                                            <option data-kt-flag="flags/gabon.svg"
                                                @if ($item->language == 'ga') selected @endif value="ga">
                                                Gaeilge - Irish (beta)
                                            </option>
                                            <option data-kt-flag="flags/greenland.svg"
                                                @if ($item->language == 'gl') selected @endif value="gl">Galego
                                                - Galician
                                                (beta)
                                            </option>
                                            <option data-kt-flag="flags/croatia.svg"
                                                @if ($item->language == 'hr') selected @endif value="hr">
                                                Hrvatski - Croatian
                                            </option>
                                            <option data-kt-flag="flags/italy.svg"
                                                @if ($item->language == 'it') selected @endif value="it">
                                                Italiano - Italian
                                            </option>
                                            <option data-kt-flag="flags/hungary.svg"
                                                @if ($item->language == 'hu') selected @endif value="hu">Magyar
                                                - Hungarian
                                            </option>
                                            <option data-kt-flag="flags/netherlands.svg"
                                                @if ($item->language == 'nl') selected @endif value="nl">
                                                Nederlands - Dutch
                                            </option>
                                            <option data-kt-flag="flags/norway.svg"
                                                @if ($item->language == 'no') selected @endif value="no">Norsk
                                                - Norwegian
                                            </option>
                                            <option data-kt-flag="flags/poland.svg"
                                                @if ($item->language == 'pl') selected @endif value="pl">Polski
                                                - Polish
                                            </option>
                                            <option data-kt-flag="flags/portugal.svg"
                                                @if ($item->language == 'pt') selected @endif value="pt">
                                                Português -
                                                Portuguese
                                            </option>
                                            <option data-kt-flag="flags/romania.svg"
                                                @if ($item->language == 'ro') selected @endif value="ro">Română
                                                - Romanian
                                            </option>
                                            <option data-kt-flag="flags/slovakia.svg"
                                                @if ($item->language == 'sk') selected @endif value="sk">
                                                Slovenčina - Slovak
                                            </option>
                                            <option data-kt-flag="flags/finland.svg"
                                                @if ($item->language == 'fi') selected @endif value="fi">Suomi
                                                - Finnish
                                            </option>
                                            <option data-kt-flag="flags/el-salvador.svg"
                                                @if ($item->language == 'sv') selected @endif value="sv">
                                                Svenska - Swedish
                                            </option>
                                            <option data-kt-flag="flags/virgin-islands.svg"
                                                @if ($item->language == 'vi') selected @endif value="vi">Tiếng
                                                Việt -
                                                Vietnamese</option>
                                            <option data-kt-flag="flags/turkey.svg"
                                                @if ($item->language == 'tr') selected @endif value="tr">Türkçe
                                                - Turkish
                                            </option>
                                            <option data-kt-flag="flags/greece.svg"
                                                @if ($item->language == 'el') selected @endif value="el">
                                                Ελληνικά - Greek
                                            </option>
                                            <option data-kt-flag="flags/bulgaria.svg"
                                                @if ($item->language == 'bg') selected @endif value="bg">
                                                Български език -
                                                Bulgarian</option>
                                            <option data-kt-flag="flags/russia.svg"
                                                @if ($item->language == 'ru') selected @endif value="ru">
                                                Русский - Russian
                                            </option>
                                            <option data-kt-flag="flags/suriname.svg"
                                                @if ($item->language == 'sr') selected @endif value="sr">Српски
                                                - Serbian
                                            </option>
                                            <option data-kt-flag="flags/ukraine.svg"
                                                @if ($item->language == 'uk') selected @endif value="uk">
                                                Українська мова -
                                                Ukrainian</option>
                                            <option data-kt-flag="flags/israel.svg"
                                                @if ($item->language == 'he') selected @endif value="he">
                                                עִבְרִית - Hebrew
                                            </option>
                                            <option data-kt-flag="flags/pakistan.svg"
                                                @if ($item->language == 'ur') selected @endif value="ur">اردو -
                                                Urdu (beta)
                                            </option>
                                            <option data-kt-flag="flags/argentina.svg"
                                                @if ($item->language == 'ar') selected @endif value="ar">
                                                العربية - Arabic
                                            </option>
                                            <option data-kt-flag="flags/argentina.svg"
                                                @if ($item->language == 'fa') selected @endif value="fa">فارسی
                                                - Persian
                                            </option>
                                            <option data-kt-flag="flags/mauritania.svg"
                                                @if ($item->language == 'mr') selected @endif value="mr">मराठी
                                                - Marathi
                                            </option>
                                            <option data-kt-flag="flags/india.svg"
                                                @if ($item->language == 'hi') selected @endif value="hi">हिन्दी
                                                - Hindi</option>
                                            <option data-kt-flag="flags/bangladesh.svg"
                                                @if ($item->language == 'bn') selected @endif value="bn">বাংলা
                                                - Bangla
                                            </option>
                                            <option data-kt-flag="flags/guam.svg"
                                                @if ($item->language == 'gu') selected @endif value="gu">
                                                ગુજરાતી - Gujarati
                                            </option>
                                            <option data-kt-flag="flags/india.svg"
                                                @if ($item->language == 'ta') selected @endif value="ta">தமிழ்
                                                - Tamil</option>
                                            <option data-kt-flag="flags/saint-kitts-and-nevis.svg"
                                                @if ($item->language == 'kn') selected @endif value="kn">ಕನ್ನಡ
                                                -
                                                Kannada</option>
                                            <option data-kt-flag="flags/thailand.svg"
                                                @if ($item->language == 'th') selected @endif value="th">
                                                ภาษาไทย - Thai
                                            </option>
                                            <option data-kt-flag="flags/south-korea.svg"
                                                @if ($item->language == 'ko') selected @endif value="ko">한국어 -
                                                Korean
                                            </option>
                                            <option data-kt-flag="flags/japan.svg"
                                                @if ($item->language == 'ja') selected @endif value="ja">日本語 -
                                                Japanese</option>
                                            <option data-kt-flag="flags/china.svg"
                                                @if ($item->language == 'zh-cn') selected @endif value="zh-cn">简体中文 -
                                                Simplified
                                                Chinese
                                            </option>
                                            <option data-kt-flag="flags/taiwan.svg"
                                                @if ($item->language == 'zh-tw') selected @endif value="zh-tw">繁體中文 -
                                                Traditional
                                                Chinese
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row mb-6">
                                    <label class="col-lg-7 col-form-label  fw-semibold fs-6">Time Zone</label>
                                    <div class="col-lg-5 fv-row">
                                        <select name="timezone" aria-label="Select a Timezone" data-control="select2"
                                            data-placeholder="Select a timezone.."
                                            class="form-select form-select-solid form-select-lg">
                                            <option value="" disabled>Select a Timezone..</option>
                                            <option data-bs-offset="-39600"
                                                @if ($item->time_zone == 'International') selected @endif
                                                value="International">
                                                (GMT-11:00)
                                                International Date Line West</option>
                                            <option data-bs-offset="-39600"
                                                @if ($item->time_zone == 'Midway_Island') selected @endif
                                                value="Midway_Island">(GMT-11:00) Midway
                                                Island
                                            </option>
                                            <option data-bs-offset="-39600"
                                                @if ($item->time_zone == 'Samoa') selected @endif value="Samoa">
                                                (GMT-11:00) Samoa</option>
                                            <option data-bs-offset="-36000"
                                                @if ($item->time_zone == 'Hawaii') selected @endif value="Hawaii">
                                                (GMT-10:00) Hawaii</option>
                                            <option data-bs-offset="-28800"
                                                @if ($item->time_zone == 'Alaska') selected @endif value="Alaska">
                                                (GMT-08:00) Alaska</option>
                                            <option data-bs-offset="-25200"
                                                @if ($item->time_zone == 'Pacific_Time_Canada') selected @endif
                                                value="Pacific_Time_Canada">
                                                (GMT-07:00)
                                                Pacific Time (US &amp; Canada)</option>
                                            <option data-bs-offset="-25200"
                                                @if ($item->time_zone == 'Tijuana') selected @endif value="Tijuana">
                                                (GMT-07:00) Tijuana</option>
                                            <option data-bs-offset="-25200"
                                                @if ($item->time_zone == 'Arizona') selected @endif value="Arizona">
                                                (GMT-07:00) Arizona</option>
                                            <option data-bs-offset="-21600"
                                                @if ($item->time_zone == 'Mountain_Time_Canada') selected @endif
                                                value="Mountain_Time_Canada">
                                                (GMT-06:00) Mountain Time (US &amp; Canada)</option>
                                            <option data-bs-offset="-21600"
                                                @if ($item->time_zone == 'Chihuahua') selected @endif value="Chihuahua">
                                                (GMT-06:00) Chihuahua
                                            </option>
                                            <option data-bs-offset="-21600"
                                                @if ($item->time_zone == 'Mazatlan') selected @endif value="Mazatlan">
                                                (GMT-06:00) Mazatlan</option>
                                            <option data-bs-offset="-21600"
                                                @if ($item->time_zone == 'Saskatchewan') selected @endif value="Saskatchewan">
                                                (GMT-06:00) Saskatchewan
                                            </option>
                                            <option data-bs-offset="-21600"
                                                @if ($item->time_zone == 'Central_America') selected @endif
                                                value="Central_America">(GMT-06:00) Central
                                                America</option>
                                            <option data-bs-offset="-18000"
                                                @if ($item->time_zone == 'Central_Time_Canada') selected @endif
                                                value="Central_Time_Canada)">
                                                (GMT-05:00)
                                                Central Time (US &amp; Canada)</option>
                                            <option data-bs-offset="-18000"
                                                @if ($item->time_zone == 'Guadalajara') selected @endif value="Guadalajara">
                                                (GMT-05:00) Guadalajara
                                            </option>
                                            <option data-bs-offset="-18000"
                                                @if ($item->time_zone == 'Mexico_City') selected @endif value="Mexico_City">
                                                (GMT-05:00) Mexico City
                                            </option>
                                            <option data-bs-offset="-18000"
                                                @if ($item->time_zone == 'Monterrey') selected @endif value="Monterrey">
                                                (GMT-05:00) Monterrey
                                            </option>
                                            <option data-bs-offset="-18000"
                                                @if ($item->time_zone == 'Bogota') selected @endif value="Bogota">
                                                (GMT-05:00) Bogota</option>
                                            <option data-bs-offset="-18000"
                                                @if ($item->time_zone == 'Lima') selected @endif value="Lima">
                                                (GMT-05:00) Lima</option>
                                            <option data-bs-offset="-18000"
                                                @if ($item->time_zone == 'Quito') selected @endif value="Quito">
                                                (GMT-05:00) Quito</option>
                                            <option data-bs-offset="-14400"
                                                @if ($item->time_zone == 'Eastern_Time_Canada') selected @endif
                                                value="Eastern_Time_Canada)">
                                                (GMT-04:00)
                                                Eastern Time (US &amp; Canada)</option>
                                            <option data-bs-offset="-14400"
                                                @if ($item->time_zone == 'Indiana_East') selected @endif value="Indiana_East">
                                                (GMT-04:00) Indiana
                                                (East)
                                            </option>
                                            <option data-bs-offset="-14400"
                                                @if ($item->time_zone == 'Caracas') selected @endif value="Caracas">
                                                (GMT-04:00) Caracas</option>
                                            <option data-bs-offset="-14400"
                                                @if ($item->time_zone == 'La') selected @endif value="La Paz">
                                                (GMT-04:00) La Paz</option>
                                            <option data-bs-offset="-14400"
                                                @if ($item->time_zone == 'Georgetown') selected @endif value="Georgetown">
                                                (GMT-04:00) Georgetown
                                            </option>
                                            <option data-bs-offset="-10800"
                                                @if ($item->time_zone == 'Atlantic_Time_Canada') selected @endif
                                                value="Atlantic_Time_Canada">(GMT-03:00)
                                                Atlantic Time (Canada)</option>
                                            <option data-bs-offset="-10800"
                                                @if ($item->time_zone == 'Santiago') selected @endif value="Santiago">
                                                (GMT-03:00) Santiago</option>
                                            <option data-bs-offset="-10800"
                                                @if ($item->time_zone == 'Brasilia') selected @endif value="Brasilia">
                                                (GMT-03:00) Brasilia</option>
                                            <option data-bs-offset="-10800"
                                                @if ($item->time_zone == 'Buenos') selected @endif value="Buenos Aires">
                                                (GMT-03:00) Buenos Aires
                                            </option>
                                            <option data-bs-offset="-9000"
                                                @if ($item->time_zone == 'Newfoundland') selected @endif value="Newfoundland">
                                                (GMT-02:30) Newfoundland
                                            </option>
                                            <option data-bs-offset="-7200"
                                                @if ($item->time_zone == 'Greenland') selected @endif value="Greenland">
                                                (GMT-02:00) Greenland
                                            </option>
                                            <option data-bs-offset="-7200"
                                                @if ($item->time_zone == 'Mid_Atlantic') selected @endif value="Mid_Atlantic">
                                                (GMT-02:00) Mid-Atlantic
                                            </option>
                                            <option data-bs-offset="-3600"
                                                @if ($item->time_zone == 'Cape_Verde_Is') selected @endif
                                                value="Cape_Verde_Is">(GMT-01:00) Cape Verde
                                                Is.
                                            </option>
                                            <option data-bs-offset="0"
                                                @if ($item->time_zone == 'Azores') selected @endif value="Azores">(GMT)
                                                Azores</option>
                                            <option data-bs-offset="0"
                                                @if ($item->time_zone == 'Monrovia') selected @endif value="Monrovia">
                                                (GMT) Monrovia</option>
                                            <option data-bs-offset="0"
                                                @if ($item->time_zone == 'UTC') selected @endif value="UTC">(GMT)
                                                UTC</option>
                                            <option data-bs-offset="3600"
                                                @if ($item->time_zone == 'Dublin') selected @endif value="Dublin">
                                                (GMT+01:00) Dublin</option>
                                            <option data-bs-offset="3600"
                                                @if ($item->time_zone == 'Edinburgh') selected @endif value="Edinburgh">
                                                (GMT+01:00) Edinburgh</option>
                                            <option data-bs-offset="3600"
                                                @if ($item->time_zone == 'Lisbon') selected @endif value="Lisbon">
                                                (GMT+01:00) Lisbon</option>
                                            <option data-bs-offset="3600"
                                                @if ($item->time_zone == 'London') selected @endif value="London">
                                                (GMT+01:00) London</option>
                                            <option data-bs-offset="3600"
                                                @if ($item->time_zone == 'Casablanca') selected @endif value="Casablanca">
                                                (GMT+01:00) Casablanca
                                            </option>
                                            <option data-bs-offset="3600"
                                                @if ($item->time_zone == 'West_Central_Africa') selected @endif
                                                value="West_Central_Africa">(GMT+01:00) West
                                                Central
                                                Africa</option>
                                            <option data-bs-offset="7200"
                                                @if ($item->time_zone == 'Belgrade') selected @endif value="Belgrade">
                                                (GMT+02:00) Belgrade</option>
                                            <option data-bs-offset="7200"
                                                @if ($item->time_zone == 'Bratislava') selected @endif value="Bratislava">
                                                (GMT+02:00) Bratislava
                                            </option>
                                            <option data-bs-offset="7200"
                                                @if ($item->time_zone == 'Budapest') selected @endif value="Budapest">
                                                (GMT+02:00) Budapest</option>
                                            <option data-bs-offset="7200"
                                                @if ($item->time_zone == 'Ljubljana') selected @endif value="Ljubljana">
                                                (GMT+02:00) Ljubljana</option>
                                            <option data-bs-offset="7200"
                                                @if ($item->time_zone == 'Prague') selected @endif value="Prague">
                                                (GMT+02:00) Prague</option>
                                            <option data-bs-offset="7200"
                                                @if ($item->time_zone == 'Sarajevo') selected @endif value="Sarajevo">
                                                (GMT+02:00) Sarajevo</option>
                                            <option data-bs-offset="7200"
                                                @if ($item->time_zone == 'Skopje') selected @endif value="Skopje">
                                                (GMT+02:00) Skopje</option>
                                            <option data-bs-offset="7200"
                                                @if ($item->time_zone == 'Warsaw') selected @endif value="Warsaw">
                                                (GMT+02:00) Warsaw</option>
                                            <option data-bs-offset="7200"
                                                @if ($item->time_zone == 'Zagreb') selected @endif value="Zagreb">
                                                (GMT+02:00) Zagreb</option>
                                            <option data-bs-offset="7200"
                                                @if ($item->time_zone == 'Brussels') selected @endif value="Brussels">
                                                (GMT+02:00) Brussels</option>
                                            <option data-bs-offset="7200"
                                                @if ($item->time_zone == 'Copenhagen') selected @endif value="Copenhagen">
                                                (GMT+02:00) Copenhagen
                                            </option>
                                            <option data-bs-offset="7200"
                                                @if ($item->time_zone == 'Madrid') selected @endif value="Madrid">
                                                (GMT+02:00) Madrid</option>
                                            <option data-bs-offset="7200"
                                                @if ($item->time_zone == 'Paris') selected @endif value="Paris">
                                                (GMT+02:00) Paris</option>
                                            <option data-bs-offset="7200"
                                                @if ($item->time_zone == 'Amsterdam') selected @endif value="Amsterdam">
                                                (GMT+02:00) Amsterdam</option>
                                            <option data-bs-offset="7200"
                                                @if ($item->time_zone == 'Berlin') selected @endif value="Berlin">
                                                (GMT+02:00) Berlin</option>
                                            <option data-bs-offset="7200"
                                                @if ($item->time_zone == 'Bern') selected @endif value="Bern">
                                                (GMT+02:00) Bern</option>
                                            <option data-bs-offset="7200"
                                                @if ($item->time_zone == 'Rome') selected @endif value="Rome">
                                                (GMT+02:00) Rome</option>
                                            <option data-bs-offset="7200"
                                                @if ($item->time_zone == 'Stockholm') selected @endif value="Stockholm">
                                                (GMT+02:00) Stockholm</option>
                                            <option data-bs-offset="7200"
                                                @if ($item->time_zone == 'Vienna') selected @endif value="Vienna">
                                                (GMT+02:00) Vienna</option>
                                            <option data-bs-offset="7200"
                                                @if ($item->time_zone == 'Cairo') selected @endif value="Cairo">
                                                (GMT+02:00) Cairo</option>
                                            <option data-bs-offset="7200"
                                                @if ($item->time_zone == 'Harare') selected @endif value="Harare">
                                                (GMT+02:00) Harare</option>
                                            <option data-bs-offset="7200"
                                                @if ($item->time_zone == 'Pretoria') selected @endif value="Pretoria">
                                                (GMT+02:00) Pretoria</option>
                                            <option data-bs-offset="10800"
                                                @if ($item->time_zone == 'Bucharest') selected @endif value="Bucharest">
                                                (GMT+03:00) Bucharest
                                            </option>
                                            <option data-bs-offset="10800"
                                                @if ($item->time_zone == 'Helsinki') selected @endif value="Helsinki">
                                                (GMT+03:00) Helsinki</option>
                                            <option data-bs-offset="10800"
                                                @if ($item->time_zone == 'Kiev') selected @endif value="Kiev">
                                                (GMT+03:00) Kiev</option>
                                            <option data-bs-offset="10800"
                                                @if ($item->time_zone == 'Kyiv') selected @endif value="Kyiv">
                                                (GMT+03:00) Kyiv</option>
                                            <option data-bs-offset="10800"
                                                @if ($item->time_zone == 'Riga') selected @endif value="Riga">
                                                (GMT+03:00) Riga</option>
                                            <option data-bs-offset="10800"
                                                @if ($item->time_zone == 'Sofia') selected @endif value="Sofia">
                                                (GMT+03:00) Sofia</option>
                                            <option data-bs-offset="10800"
                                                @if ($item->time_zone == 'Tallinn') selected @endif value="Tallinn">
                                                (GMT+03:00) Tallinn</option>
                                            <option data-bs-offset="10800"
                                                @if ($item->time_zone == 'Vilnius') selected @endif value="Vilnius">
                                                (GMT+03:00) Vilnius</option>
                                            <option data-bs-offset="10800"
                                                @if ($item->time_zone == 'Athens') selected @endif value="Athens">
                                                (GMT+03:00) Athens</option>
                                            <option data-bs-offset="10800"
                                                @if ($item->time_zone == 'Istanbul') selected @endif value="Istanbul">
                                                (GMT+03:00) Istanbul</option>
                                            <option data-bs-offset="10800"
                                                @if ($item->time_zone == 'Minsk') selected @endif value="Minsk">
                                                (GMT+03:00) Minsk</option>
                                            <option data-bs-offset="10800"
                                                @if ($item->time_zone == 'Jerusalem') selected @endif value="Jerusalem">
                                                (GMT+03:00) Jerusalem
                                            </option>
                                            <option data-bs-offset="10800"
                                                @if ($item->time_zone == 'Moscow') selected @endif value="Moscow">
                                                (GMT+03:00) Moscow</option>
                                            <option data-bs-offset="10800"
                                                @if ($item->time_zone == 'St_Petersburg') selected @endif
                                                value="St_Petersburg">(GMT+03:00) St.
                                                Petersburg
                                            </option>
                                            <option data-bs-offset="10800"
                                                @if ($item->time_zone == 'Volgograd') selected @endif value="Volgograd">
                                                (GMT+03:00) Volgograd
                                            </option>
                                            <option data-bs-offset="10800"
                                                @if ($item->time_zone == 'Kuwait') selected @endif value="Kuwait">
                                                (GMT+03:00) Kuwait</option>
                                            <option data-bs-offset="10800"
                                                @if ($item->time_zone == 'Riyadh') selected @endif value="Riyadh">
                                                (GMT+03:00) Riyadh</option>
                                            <option data-bs-offset="10800"
                                                @if ($item->time_zone == 'Nairobi') selected @endif value="Nairobi">
                                                (GMT+03:00) Nairobi</option>
                                            <option data-bs-offset="10800"
                                                @if ($item->time_zone == 'Baghdad') selected @endif value="Baghdad">
                                                (GMT+03:00) Baghdad</option>
                                            <option data-bs-offset="14400"
                                                @if ($item->time_zone == 'Abu_Dhabi') selected @endif value="Abu_Dhabi">
                                                (GMT+04:00) Abu Dhabi
                                            </option>
                                            <option data-bs-offset="14400"
                                                @if ($item->time_zone == 'Muscat') selected @endif value="Muscat">
                                                (GMT+04:00) Muscat</option>
                                            <option data-bs-offset="14400"
                                                @if ($item->time_zone == 'Baku') selected @endif value="Baku">
                                                (GMT+04:00) Baku</option>
                                            <option data-bs-offset="14400"
                                                @if ($item->time_zone == 'Tbilisi') selected @endif value="Tbilisi">
                                                (GMT+04:00) Tbilisi</option>
                                            <option data-bs-offset="14400"
                                                @if ($item->time_zone == 'Yerevan') selected @endif value="Yerevan">
                                                (GMT+04:00) Yerevan</option>
                                            <option data-bs-offset="16200"
                                                @if ($item->time_zone == 'Tehran') selected @endif value="Tehran">
                                                (GMT+04:30) Tehran</option>
                                            <option data-bs-offset="16200"
                                                @if ($item->time_zone == 'Kabul') selected @endif value="Kabul">
                                                (GMT+04:30) Kabul</option>
                                            <option data-bs-offset="18000"
                                                @if ($item->time_zone == 'Ekaterinburg') selected @endif value="Ekaterinburg">
                                                (GMT+05:00) Ekaterinburg
                                            </option>
                                            <option data-bs-offset="18000"
                                                @if ($item->time_zone == 'Islamabad') selected @endif value="Islamabad">
                                                (GMT+05:00) Islamabad
                                            </option>
                                            <option data-bs-offset="18000"
                                                @if ($item->time_zone == 'Karachi') selected @endif value="Karachi">
                                                (GMT+05:00) Karachi</option>
                                            <option data-bs-offset="18000"
                                                @if ($item->time_zone == 'Tashkent') selected @endif value="Tashkent">
                                                (GMT+05:00) Tashkent</option>
                                            <option data-bs-offset="19800"
                                                @if ($item->time_zone == 'Chennai') selected @endif value="Chennai">
                                                (GMT+05:30) Chennai</option>
                                            <option data-bs-offset="19800"
                                                @if ($item->time_zone == 'Kolkata') selected @endif value="Kolkata">
                                                (GMT+05:30) Kolkata</option>
                                            <option data-bs-offset="19800"
                                                @if ($item->time_zone == 'Mumbai') selected @endif value="Mumbai">
                                                (GMT+05:30) Mumbai</option>
                                            <option data-bs-offset="19800"
                                                @if ($item->time_zone == 'New') selected @endif value="New Delhi">
                                                (GMT+05:30) New Delhi
                                            </option>
                                            <option data-bs-offset="19800"
                                                @if ($item->time_zone == 'Sri_Jayawardenepura') selected @endif
                                                value="Sri_Jayawardenepura">(GMT+05:30) Sri
                                                Jayawardenepura</option>
                                            <option data-bs-offset="20700"
                                                @if ($item->time_zone == 'Kathmandu') selected @endif value="Kathmandu">
                                                (GMT+05:45) Kathmandu
                                            </option>
                                            <option data-bs-offset="21600"
                                                @if ($item->time_zone == 'Astana') selected @endif value="Astana">
                                                (GMT+06:00) Astana</option>
                                            <option data-bs-offset="21600"
                                                @if ($item->time_zone == 'Dhaka') selected @endif value="Dhaka">
                                                (GMT+06:00) Dhaka</option>
                                            <option data-bs-offset="21600"
                                                @if ($item->time_zone == 'Almaty') selected @endif value="Almaty">
                                                (GMT+06:00) Almaty</option>
                                            <option data-bs-offset="21600"
                                                @if ($item->time_zone == 'Urumqi') selected @endif value="Urumqi">
                                                (GMT+06:00) Urumqi</option>
                                            <option data-bs-offset="23400"
                                                @if ($item->time_zone == 'Rangoon') selected @endif value="Rangoon">
                                                (GMT+06:30) Rangoon</option>
                                            <option data-bs-offset="25200"
                                                @if ($item->time_zone == 'Novosibirsk') selected @endif value="Novosibirsk">
                                                (GMT+07:00) Novosibirsk
                                            </option>
                                            <option data-bs-offset="25200"
                                                @if ($item->time_zone == 'Bangkok') selected @endif value="Bangkok">
                                                (GMT+07:00) Bangkok</option>
                                            <option data-bs-offset="25200"
                                                @if ($item->time_zone == 'Hanoi') selected @endif value="Hanoi">
                                                (GMT+07:00) Hanoi</option>
                                            <option data-bs-offset="25200"
                                                @if ($item->time_zone == 'Jakarta') selected @endif value="Jakarta">
                                                (GMT+07:00) Jakarta</option>
                                            <option data-bs-offset="25200"
                                                @if ($item->time_zone == 'Krasnoyarsk') selected @endif value="Krasnoyarsk">
                                                (GMT+07:00) Krasnoyarsk
                                            </option>
                                            <option data-bs-offset="28800"
                                                @if ($item->time_zone == 'Beijing') selected @endif value="Beijing">
                                                (GMT+08:00) Beijing</option>
                                            <option data-bs-offset="28800"
                                                @if ($item->time_zone == 'Chongqing') selected @endif value="Chongqing">
                                                (GMT+08:00) Chongqing
                                            </option>
                                            <option data-bs-offset="28800"
                                                @if ($item->time_zone == 'Hong_Kong') selected @endif value="Hong_Kong">
                                                (GMT+08:00) Hong Kong
                                            </option>
                                            <option data-bs-offset="28800"
                                                @if ($item->time_zone == 'Kuala_Lumpur') selected @endif
                                                value="Kuala_Lumpur">(GMT+08:00) Kuala Lumpur
                                            </option>
                                            <option data-bs-offset="28800"
                                                @if ($item->time_zone == 'Singapore') selected @endif value="Singapore">
                                                (GMT+08:00) Singapore
                                            </option>
                                            <option data-bs-offset="28800"
                                                @if ($item->time_zone == 'Taipei') selected @endif value="Taipei">
                                                (GMT+08:00) Taipei</option>
                                            <option data-bs-offset="28800"
                                                @if ($item->time_zone == 'Perth') selected @endif value="Perth">
                                                (GMT+08:00) Perth</option>
                                            <option data-bs-offset="28800"
                                                @if ($item->time_zone == 'Irkutsk') selected @endif value="Irkutsk">
                                                (GMT+08:00) Irkutsk</option>
                                            <option data-bs-offset="28800"
                                                @if ($item->time_zone == 'Ulaan') selected @endif
                                                value="Ulaan Bataar">(GMT+08:00) Ulaan Bataar
                                            </option>
                                            <option data-bs-offset="32400"
                                                @if ($item->time_zone == 'Seoul') selected @endif value="Seoul">
                                                (GMT+09:00) Seoul</option>
                                            <option data-bs-offset="32400"
                                                @if ($item->time_zone == 'Osaka') selected @endif value="Osaka">
                                                (GMT+09:00) Osaka</option>
                                            <option data-bs-offset="32400"
                                                @if ($item->time_zone == 'Sapporo') selected @endif value="Sapporo">
                                                (GMT+09:00) Sapporo</option>
                                            <option data-bs-offset="32400"
                                                @if ($item->time_zone == 'Tokyo') selected @endif value="Tokyo">
                                                (GMT+09:00) Tokyo</option>
                                            <option data-bs-offset="32400"
                                                @if ($item->time_zone == 'Yakutsk') selected @endif value="Yakutsk">
                                                (GMT+09:00) Yakutsk</option>
                                            <option data-bs-offset="34200"
                                                @if ($item->time_zone == 'Darwin') selected @endif value="Darwin">
                                                (GMT+09:30) Darwin</option>
                                            <option data-bs-offset="34200"
                                                @if ($item->time_zone == 'Adelaide') selected @endif value="Adelaide">
                                                (GMT+09:30) Adelaide
                                            </option>
                                            <option data-bs-offset="36000"
                                                @if ($item->time_zone == 'Canberra') selected @endif value="Canberra">
                                                (GMT+10:00) Canberra
                                            </option>
                                            <option data-bs-offset="36000"
                                                @if ($item->time_zone == 'Melbourne') selected @endif value="Melbourne">
                                                (GMT+10:00) Melbourne
                                            </option>
                                            <option data-bs-offset="36000"
                                                @if ($item->time_zone == 'Sydney') selected @endif value="Sydney">
                                                (GMT+10:00) Sydney</option>
                                            <option data-bs-offset="36000"
                                                @if ($item->time_zone == 'Brisbane') selected @endif value="Brisbane">
                                                (GMT+10:00) Brisbane
                                            </option>
                                            <option data-bs-offset="36000"
                                                @if ($item->time_zone == 'Hobart') selected @endif value="Hobart">
                                                (GMT+10:00) Hobart</option>
                                            <option data-bs-offset="36000"
                                                @if ($item->time_zone == 'Vladivostok') selected @endif value="Vladivostok">
                                                (GMT+10:00) Vladivostok
                                            </option>
                                            <option data-bs-offset="36000"
                                                @if ($item->time_zone == 'Guam') selected @endif value="Guam">
                                                (GMT+10:00) Guam</option>
                                            <option data-bs-offset="36000"
                                                @if ($item->time_zone == 'Port_Moresby') selected @endif
                                                value="Port_Moresby">(GMT+10:00) Port Moresby
                                            </option>
                                            <option data-bs-offset="36000"
                                                @if ($item->time_zone == 'Solomon_Is') selected @endif value="Solomon_Is">
                                                (GMT+10:00) Solomon Is.
                                            </option>
                                            <option data-bs-offset="39600"
                                                @if ($item->time_zone == 'Magadan') selected @endif value="Magadan">
                                                (GMT+11:00) Magadan</option>
                                            <option data-bs-offset="39600"
                                                @if ($item->time_zone == 'New_Caledonia') selected @endif
                                                value="New_Caledonia">(GMT+11:00) New
                                                Caledonia
                                            </option>
                                            <option data-bs-offset="43200"
                                                @if ($item->time_zone == 'Fiji') selected @endif value="Fiji">
                                                (GMT+12:00) Fiji</option>
                                            <option data-bs-offset="43200"
                                                @if ($item->time_zone == 'Kamchatka') selected @endif value="Kamchatka">
                                                (GMT+12:00) Kamchatka
                                            </option>
                                            <option data-bs-offset="43200"
                                                @if ($item->time_zone == 'Marshall_Is') selected @endif value="Marshall_Is">
                                                (GMT+12:00) Marshall Is.
                                            </option>
                                            <option data-bs-offset="43200"
                                                @if ($item->time_zone == 'Auckland') selected @endif value="Auckland">
                                                (GMT+12:00) Auckland
                                            </option>
                                            <option data-bs-offset="43200"
                                                @if ($item->time_zone == 'Wellington') selected @endif value="Wellington">
                                                (GMT+12:00) Wellington
                                            </option>
                                            <option data-bs-offset="46800"
                                                @if ($item->time_zone == 'Nukualofa') selected @endif value="Nukualofa">
                                                (GMT+13:00) Nuku'alofa
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex justify-content-end py-6 px-9">
                                <button type="reset"
                                    class="btn btn-light btn-active-light-primary me-2">Discard</button>
                                <button type="submit" class="btn btn-primary"
                                    id="kt_account_profile_details_submit">Save
                                    Changes</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card mb-4 mb-xl-6" id="change-password">
                    <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                        data-bs-target="#kt_account_signin_method">
                        <div class="card-title m-0">
                            <h3 class="fw-bold m-0">Sign-in Method</h3>
                        </div>
                    </div>
                    <div id="kt_account_settings_signin_method" class="collapse show">
                        <div class="card-body border-top p-9">
                            <div class="d-flex flex-wrap align-items-center">
                                <div id="kt_signin_email">
                                    <div class="fs-6 fw-bold mb-1">Email Address</div>
                                    <div class="fw-semibold text-gray-600">{{ $item->email }}</div>
                                </div>
                                <div id="kt_signin_email_edit" class="flex-row-fluid d-none">
                                    <form class="form" method="POST" action="/student/update-email">
                                        @csrf
                                        <div class="row mb-6">
                                            <div class="col-lg-6 mb-4 mb-lg-0">
                                                <div class="fv-row mb-0">
                                                    <label for="emailaddress" class="form-label fs-6 fw-bold mb-3">Enter
                                                        New
                                                        Email Address</label>
                                                    <input type="email"
                                                        class="form-control form-control-lg form-control-solid"
                                                        id="emailaddress" placeholder="Email Address"
                                                        name="emailaddress" value="{{ $item->email }}" required />
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="fv-row mb-0">
                                                    <label for="confirmemailpassword"
                                                        class="form-label fs-6 fw-bold mb-3">Confirm Password</label>
                                                    <input type="password"
                                                        class="form-control form-control-lg form-control-solid"
                                                        name="confirmemailpassword" id="confirmemailpassword"
                                                        required />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex">
                                            <button id="kt_signin_submit" type="submit"
                                                class="btn btn-primary me-2 px-6">Update Email</button>
                                            <button id="kt_signin_cancel" type="button"
                                                class="btn btn-color-gray-400 btn-active-light-primary px-6">Cancel</button>
                                        </div>
                                    </form>
                                </div>
                                <div id="kt_signin_email_button" class="ms-auto">
                                    <button class="btn btn-light btn-active-light-primary">Change Email</button>
                                </div>
                            </div>
                            <div class="separator separator-dashed my-6"></div>
                            <div class="d-flex flex-wrap align-items-center mb-10">
                                <div id="kt_signin_password">
                                    <div class="fs-6 fw-bold mb-1">Password</div>
                                    <div class="fw-semibold text-gray-600">************</div>
                                </div>
                                <div id="kt_signin_password_edit" class="flex-row-fluid d-none">
                                    <form class="form" method="POST" action="/student/update-user-password">
                                        {{-- id="kt_signin_change_password" --}}
                                        @csrf
                                        <div class="row mb-1">
                                            <div class="col-lg-4">
                                                <div class="fv-row mb-0">
                                                    <label for="currentpassword"
                                                        class="form-label fs-6 fw-bold mb-3">Current Password</label>
                                                    <input type="password"
                                                        class="form-control form-control-lg form-control-solid"
                                                        name="currentpassword" id="currentpassword" required />
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="fv-row mb-0">
                                                    <label for="newpassword" class="form-label fs-6 fw-bold mb-3">New
                                                        Password</label>
                                                    <input type="password"
                                                        class="form-control form-control-lg form-control-solid"
                                                        name="newpassword" id="newpassword" required />
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="fv-row mb-0">
                                                    <label for="confirmpassword"
                                                        class="form-label fs-6 fw-bold mb-3">Confirm New Password</label>
                                                    <input type="password"
                                                        class="form-control form-control-lg form-control-solid"
                                                        name="confirmpassword" id="confirmpassword" required />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-text mb-5">Password must be at least 8 character and contain
                                            symbols
                                        </div>
                                        <div class="d-flex">
                                            <button type="submit" class="btn btn-primary me-2 px-6">Update
                                                Password</button>
                                            <button id="kt_password_cancel" type="button"
                                                class="btn btn-color-gray-400 btn-active-light-primary px-6">Cancel</button>
                                        </div>
                                    </form>
                                </div>
                                <div id="kt_signin_password_button" class="ms-auto">
                                    <button class="btn btn-light btn-active-light-primary">Reset Password</button>
                                </div>
                            </div>
                            <div class="notice d-flex bg-light-blue rounded border-blue border border-dashed p-6">
                                <span class="svg-icon svg-icon-2tx svg-icon-blue me-4">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path opacity="0.3"
                                            d="M20.5543 4.37824L12.1798 2.02473C12.0626 1.99176 11.9376 1.99176 11.8203 2.02473L3.44572 4.37824C3.18118 4.45258 3 4.6807 3 4.93945V13.569C3 14.6914 3.48509 15.8404 4.4417 16.984C5.17231 17.8575 6.18314 18.7345 7.446 19.5909C9.56752 21.0295 11.6566 21.912 11.7445 21.9488C11.8258 21.9829 11.9129 22 12.0001 22C12.0872 22 12.1744 21.983 12.2557 21.9488C12.3435 21.912 14.4326 21.0295 16.5541 19.5909C17.8169 18.7345 18.8277 17.8575 19.5584 16.984C20.515 15.8404 21 14.6914 21 13.569V4.93945C21 4.6807 20.8189 4.45258 20.5543 4.37824Z"
                                            fill="currentColor" />
                                        <path
                                            d="M10.5606 11.3042L9.57283 10.3018C9.28174 10.0065 8.80522 10.0065 8.51412 10.3018C8.22897 10.5912 8.22897 11.0559 8.51412 11.3452L10.4182 13.2773C10.8099 13.6747 11.451 13.6747 11.8427 13.2773L15.4859 9.58051C15.771 9.29117 15.771 8.82648 15.4859 8.53714C15.1948 8.24176 14.7183 8.24176 14.4272 8.53714L11.7002 11.3042C11.3869 11.6221 10.874 11.6221 10.5606 11.3042Z"
                                            fill="currentColor" />
                                    </svg>
                                </span>
                                <div class="d-flex flex-stack flex-grow-1 flex-wrap flex-md-nowrap">
                                    <div class="mb-3 mb-md-0 fw-semibold">
                                        <h4 class="text-gray-900 fw-bold">Secure Your Account</h4>
                                        <div class="fs-6 text-gray-700 pe-7">Two-factor authentication adds an extra layer
                                            of
                                            security to your account. To log in, in addition you'll need to provide a 6
                                            digit
                                            code</div>
                                    </div>
                                    <a href="#" class="btn btn-blue px-6 align-self-center text-nowrap"
                                        data-bs-toggle="modal"
                                        data-bs-target="#kt_modal_two_factor_authentication">Enable</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card mb-4 mb-xl-6">
                    <div class="card-header border-0 cursor-pointer" role="button" data-bs-toggle="collapse"
                        data-bs-target="#kt_account_connected_accounts" aria-expanded="true"
                        aria-controls="kt_account_connected_accounts">
                        <div class="card-title m-0">
                            <h3 class="fw-bold m-0">Connected Accounts</h3>
                        </div>
                    </div>
                    <div id="kt_account_settings_connected_accounts" class="collapse show">
                        <div class="card-body border-top p-9">
                            <div class="notice d-flex bg-light-blue rounded border-blue border border-dashed mb-9 p-6">
                                <span class="svg-icon svg-icon-2tx svg-icon-blue me-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="39" height="36"
                                        viewBox="0 0 39 36" fill="none">
                                        <path opacity="0.3" fill-rule="evenodd" clip-rule="evenodd"
                                            d="M26.8673 12C28.9438 12 30.6272 10.3211 30.6272 8.25C30.6272 6.17893 28.9438 4.5 26.8673 4.5C24.7908 4.5 23.1074 6.17893 23.1074 8.25C23.1074 10.3211 24.7908 12 26.8673 12ZM26.8673 31.5C28.9438 31.5 30.6272 29.8211 30.6272 27.75C30.6272 25.6789 28.9438 24 26.8673 24C24.7908 24 23.1074 25.6789 23.1074 27.75C23.1074 29.8211 24.7908 31.5 26.8673 31.5ZM11.0764 27.75C11.0764 29.8211 9.39307 31.5 7.31653 31.5C5.24 31.5 3.55664 29.8211 3.55664 27.75C3.55664 25.6789 5.24 24 7.31653 24C9.39307 24 11.0764 25.6789 11.0764 27.75Z"
                                            fill="var(--kt-blue)" />
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M7.31653 12C9.39307 12 11.0764 10.3211 11.0764 8.25C11.0764 6.17893 9.39307 4.5 7.31653 4.5C5.24 4.5 3.55664 6.17893 3.55664 8.25C3.55664 10.3211 5.24 12 7.31653 12ZM14.084 7C14.084 6.44772 14.5317 6 15.084 6H19.0998C19.6521 6 20.0998 6.44772 20.0998 7V8C20.0998 8.55228 19.6521 9 19.0998 9H15.084C14.5317 9 14.084 8.55228 14.084 8V7ZM15.084 27C14.5317 27 14.084 27.4477 14.084 28V29C14.084 29.5523 14.5317 30 15.084 30H19.0998C19.6521 30 20.0998 29.5523 20.0998 29V28C20.0998 27.4477 19.6521 27 19.0998 27H15.084ZM5.0606 16C5.0606 15.4477 5.50832 15 6.0606 15H7.06852C7.6208 15 8.06852 15.4477 8.06852 16V20C8.06852 20.5523 7.6208 21 7.06852 21H6.0606C5.50832 21 5.0606 20.5523 5.0606 20V16ZM27.1152 15C26.563 15 26.1152 15.4477 26.1152 16V20C26.1152 20.5523 26.5629 21 27.1152 21H28.1231C28.6754 21 29.1231 20.5523 29.1231 20V16C29.1231 15.4477 28.6754 15 28.1232 15H27.1152Z"
                                            fill="#00A3FF" />
                                    </svg>
                                </span>
                                <div class="d-flex flex-stack flex-grow-1">
                                    <div class="fw-semibold">
                                        <div class="fs-6 text-gray-700 w-lg-75 w-100">Two-factor authentication adds an
                                            extra
                                            layer of security to your account. To log in, in you'll need to provide a 4
                                            digit
                                            amazing code.
                                            <a href="#" class="fw-bold text-blue">Learn More</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="py-2">
                                <div class="d-flex flex-stack">
                                    <div class="d-flex">
                                        <img src="/assets/media/svg/brand-logos/google-icon.svg" class="w-30px me-6"
                                            alt="">
                                        <div class="d-flex flex-column">
                                            <a href="#"
                                                class="fs-5 text-dark text-hover-primary fw-bold">Google</a>
                                            <div class="fs-6 fw-semibold text-gray-400">link with Apple Account</div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <div class="form-check form-check-solid form-switch">
                                            <input class="form-check-input w-45px h-30px" type="checkbox"
                                                id="googleswitch" checked="checked">
                                            <label class="form-check-label" for="googleswitch"></label>
                                        </div>
                                    </div>
                                </div>
                                <div class="separator separator-dashed my-5"></div>
                                <div class="d-flex flex-stack">
                                    <div class="d-flex">
                                        <img src="/assets/media/svg/brand-logos/apple-black.svg" class="w-30px me-6"
                                            alt="">
                                        <div class="d-flex flex-column">
                                            <a href="#"
                                                class="fs-5 text-dark text-hover-primary fw-bold">Apple</a>
                                            <div class="fs-6 fw-semibold text-gray-400">link with Apple Account</div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <div class="form-check form-check-solid form-switch">
                                            <input class="form-check-input w-45px h-30px" type="checkbox"
                                                id="githubswitch" checked="checked">
                                            <label class="form-check-label" for="githubswitch"></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-end py-6 px-9">
                            <button class="btn btn-light btn-active-light-primary me-2">Discard</button>
                            <button class="btn btn-primary">Save Changes</button>
                        </div>
                    </div>
                </div>



            </div>

        </div>
    @empty
    @endforelse
@endsection


@section('customjs')
    <script src="/assets/plugins/global/plugins.bundle.js"></script>
    <script src="/assets/js/scripts.bundle.js"></script>
    <script src="/assets/js/custom/account/settings/signin-methods.js"></script>

    <script>
        $(".setting").addClass("header-menu-active");
        $(".setting").addClass("active");
    </script>
@endsection
