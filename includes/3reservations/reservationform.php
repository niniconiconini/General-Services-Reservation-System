<article id="page-title">

    <h1 class="title">Reservations</h1>

</article>

<article id="reservation">

    <section id="reservationform">

        <h2 class="content">Kindly answer the questions below to give us details for your reservation.</h2>
        <br>

        <form method="post" action="reservationconfig.php">

            <table>
                <tr>
                    <td width="40%"><input type="text" name="username" id="username">Username</td>
                </tr>
            </table>
            <table>
                <tr>
                    <td width="20%"><input type="text" name="acttitle" id="acttitle">Activity Title</td>
                    <td><input type="text" name="actpurpose" id="actpurpose">Activity Purpose</td>
                </tr>
                <tr>
                    <td width="20%"><input type="datetime-local" name="actstart" id="actstart">Start</td>
                    <td width="20%"><input type="datetime-local" name="actend" id="actend">End</td>
                </tr>
                <tr>
                    <td width="20%"><select name="restype" id="restype">
                            <option value="facility">Facility</option>
                            <option value="equipment">Equipment</option>
                            <option value="laboratory">Laboratory</option>
                            <option value="material">Material</option>
                        </select>
                        <div class="purpose">Reservation Type</div>
                    </td>
                    <td width="20%"><input type="text" name="res" id="res">Reservation</td>
                </tr>
                <tr>
                    <td colspan="2">
                        <div class="buttoncontainer">
                            <input type="submit" name="submit" value="Create Reservation">
                            <input type="reset" value="Clear">
                        </div>
                    </td>
                </tr>
            </table>

        </form>

    </section>

</article>