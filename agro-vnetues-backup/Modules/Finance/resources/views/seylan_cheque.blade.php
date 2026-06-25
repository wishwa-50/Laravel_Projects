

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head><title>

</title>

    <script>
        window.onload = function() {
            window.print();
            window.onafterprint = window.close;
        };
    </script> 

    <style type="text/css">
        .style1
        {
            height: 31px;
        }
    </style>
</head>
<body style="font-family: Calibri; font-size: 10pt;">
    <form method="post" action="./Chequ_Print.aspx?CC=4507" id="form1">
<div class="aspNetHidden">
<input type="hidden" name="__VIEWSTATE" id="__VIEWSTATE" value="/wEPDwUKMTI0MDM5MDgwMw9kFgICAw9kFhYCAQ8PFgIeBFRleHQFATFkZAIDDw8WAh8ABQE0ZGQCBQ8PFgIfAAUBMGRkAgcPDxYCHwAFATlkZAIJDw8WAh8ABQEyZGQCCw8PFgIfAAUBNGRkAg0PDxYCHwAFFVNhbmRhbWFsIFRpbWJlciB3b3JrIGRkAg8PDxYCHwBlZGQCEQ8PFgIfAAUqTmluZXR5IFR3byBUaG91c2FuZCBUd28gSHVuZHJlZCBBbmQgVGhpcnR5ZGQCEw8PFgIfAAUJOTIsMjMwLjAwZGQCFQ8PFgIfAAUOQS9DIFBheWVlIE9ubHlkZGQX4d8NdKNZwUNkLhLMLKbPtdbTHOyVjomnjiDJSBIL/Q==" />
</div>

<div class="aspNetHidden">

	<input type="hidden" name="__VIEWSTATEGENERATOR" id="__VIEWSTATEGENERATOR" value="68920B3C" />
</div>
    <div align="center" id="prt">
        <table cellpadding="0" cellspacing="0" border="0px" width="816px">
            <tr>
                <td align="left">
                    <table cellpadding="0" cellspacing="0" border="0px" width="672.755906px">
                        <tr>
                            <td colspan="10" width="672.755906px" height="3.779528px">
                            </td>
                            
                        </tr>
                        <tr>
                            <td width="545.2362px" height="22.677165px">
                            </td>
                            <td width="22.677165px" height="22.677165px" align="left">
                                <span id="lblDay1">{{ $data['day1'] }}</span>
                            </td>
                            <td width="32.677165px" height="22.677165px" align="center">
                                <span id="lblDay2">{{ $data['day2'] }}</span>
                            </td>
                            <td width="22.677165px" height="22.677165px" align="center">
                                <span id="lblMonth1">{{ $data['month1'] }}</span>
                            </td>
                            <td width="32.677165px" height="22.677165px" align="center">
                                <span id="lblMonth2">{{ $data['month2'] }}</span>
                            </td>
                            <td width="22.677165px" height="22.677165px">
                            </td>
                            <td width="45.574803px" height="22.677165px">
                            </td>
                            <td width="22.677165px" height="22.677165px" align="left">
                                <span id="lblYear1">{{ $data['year1'] }}</span>
                            </td>
                            <td width="22.677165px" height="22.677165px" align="left">
                                <span id="lblYear2">{{ $data['year2'] }}</span>
                            </td>
                            <td width="0.67716px" height="22.677165px">
                            </td>
                        </tr>
                        <tr>
                            
                            <td colspan="10" width="672.755906px" height="15.77952px">
                            </td>
                        </tr>
                        <tr>
                            <td colspan="10" valign="top">
                                <table cellpadding="0" cellspacing="0" border="0" width="672.755906px">
                                    <tr>
                                        <td colspan="3" height="20.23622px">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td width="49.133858px" height="45.354331px">
                                        </td>
                                        <td width="585.826772px" align="left" valign="top">
                                            ***<span id="lblName">{{ $data['payee_name'] }} </span>***
                                        </td>
                                        <td width="37.795276px">
                                            <span id="lblBareCrossed"></span>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="10" valign="top">
                                <table cellpadding="0" cellspacing="0" border="0" width="672.755906px">
                                    <tr>
                                        <td width="411.968504px" valign="top">
                                            <table cellpadding="0" cellspacing="0" border="0" width="411.968504px">
                                                <tr>
                                                    <td width="68.031496px" height="64.251969px">
                                                    </td>
                                                    <td width="343.937008" valign="top" align="left" height="64.251969px">
                                                        ***<span id="lblAmountText">{{ $data['amount_in_words'] }}</span>
                                                        Only***
                                                    </td>
                                                </tr>
                                                
                                            </table>
                                        </td>
                                        <td width="34.015748px">
                                        </td>
                                        <td width="196.535433px" valign="top">
                                            <table cellpadding="0" cellspacing="0" border="0" width="196.535433pxpx">
                                                <tr>
                                                    <td height="10px">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="196.535433px" height="49.133858px" valign="middle" align="center">
                                                        ***<span id="lblAmount">{{ $data['amount'] }}</span>***
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                        <td width="30.23623px">
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="10" valign="top">
                                <table cellpadding="0" cellspacing="0" border="0" width="672.755906px">
                                    <tr>
                                        <td width="100.968504px" valign="top">
                                            <table cellpadding="0" cellspacing="0" border="0" width="411.968504px">
                                                <tr>
                                                    <td width="70.031496px" height="70.251969px">
                                                    </td>
                                                    <td width="70.937008" valign="top" align="left" height="50.251969px">
                                                        <span id="lblACPayee" style="border-top: 1px solid black; border-bottom: 1px solid black">{{ $data['ac_pay_only'] }}</span>
                                                    </td>
                                                </tr>
                                                
                                            </table>
                                        </td>
                                        <td width="100.015748px">
                                        </td>
                                        <td width="100.535433px" valign="top">
                                            <table cellpadding="0" cellspacing="0" border="0" width="196.535433pxpx">
                                                <tr>
                                                    <td height="10px">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td width="196.535433px" height="29.133858px" valign="middle" align="center">
                                                    </td>
                                                </tr>
                                            </table>
                                        </td>
                                        <td width="30.23623px">
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>
    </form>
</body>
</html>
