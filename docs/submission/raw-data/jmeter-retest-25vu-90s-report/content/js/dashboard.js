/*
   Licensed to the Apache Software Foundation (ASF) under one or more
   contributor license agreements.  See the NOTICE file distributed with
   this work for additional information regarding copyright ownership.
   The ASF licenses this file to You under the Apache License, Version 2.0
   (the "License"); you may not use this file except in compliance with
   the License.  You may obtain a copy of the License at

       http://www.apache.org/licenses/LICENSE-2.0

   Unless required by applicable law or agreed to in writing, software
   distributed under the License is distributed on an "AS IS" BASIS,
   WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
   See the License for the specific language governing permissions and
   limitations under the License.
*/
var showControllersOnly = false;
var seriesFilter = "";
var filtersOnlySampleSeries = true;

/*
 * Add header in statistics table to group metrics by category
 * format
 *
 */
function summaryTableHeader(header) {
    var newRow = header.insertRow(-1);
    newRow.className = "tablesorter-no-sort";
    var cell = document.createElement('th');
    cell.setAttribute("data-sorter", false);
    cell.colSpan = 1;
    cell.innerHTML = "Requests";
    newRow.appendChild(cell);

    cell = document.createElement('th');
    cell.setAttribute("data-sorter", false);
    cell.colSpan = 3;
    cell.innerHTML = "Executions";
    newRow.appendChild(cell);

    cell = document.createElement('th');
    cell.setAttribute("data-sorter", false);
    cell.colSpan = 7;
    cell.innerHTML = "Response Times (ms)";
    newRow.appendChild(cell);

    cell = document.createElement('th');
    cell.setAttribute("data-sorter", false);
    cell.colSpan = 1;
    cell.innerHTML = "Throughput";
    newRow.appendChild(cell);

    cell = document.createElement('th');
    cell.setAttribute("data-sorter", false);
    cell.colSpan = 2;
    cell.innerHTML = "Network (KB/sec)";
    newRow.appendChild(cell);
}

/*
 * Populates the table identified by id parameter with the specified data and
 * format
 *
 */
function createTable(table, info, formatter, defaultSorts, seriesIndex, headerCreator) {
    var tableRef = table[0];

    // Create header and populate it with data.titles array
    var header = tableRef.createTHead();

    // Call callback is available
    if(headerCreator) {
        headerCreator(header);
    }

    var newRow = header.insertRow(-1);
    for (var index = 0; index < info.titles.length; index++) {
        var cell = document.createElement('th');
        cell.innerHTML = info.titles[index];
        newRow.appendChild(cell);
    }

    var tBody;

    // Create overall body if defined
    if(info.overall){
        tBody = document.createElement('tbody');
        tBody.className = "tablesorter-no-sort";
        tableRef.appendChild(tBody);
        var newRow = tBody.insertRow(-1);
        var data = info.overall.data;
        for(var index=0;index < data.length; index++){
            var cell = newRow.insertCell(-1);
            cell.innerHTML = formatter ? formatter(index, data[index]): data[index];
        }
    }

    // Create regular body
    tBody = document.createElement('tbody');
    tableRef.appendChild(tBody);

    var regexp;
    if(seriesFilter) {
        regexp = new RegExp(seriesFilter, 'i');
    }
    // Populate body with data.items array
    for(var index=0; index < info.items.length; index++){
        var item = info.items[index];
        if((!regexp || filtersOnlySampleSeries && !info.supportsControllersDiscrimination || regexp.test(item.data[seriesIndex]))
                &&
                (!showControllersOnly || !info.supportsControllersDiscrimination || item.isController)){
            if(item.data.length > 0) {
                var newRow = tBody.insertRow(-1);
                for(var col=0; col < item.data.length; col++){
                    var cell = newRow.insertCell(-1);
                    cell.innerHTML = formatter ? formatter(col, item.data[col]) : item.data[col];
                }
            }
        }
    }

    // Add support of columns sort
    table.tablesorter({sortList : defaultSorts});
}

$(document).ready(function() {

    // Customize table sorter default options
    $.extend( $.tablesorter.defaults, {
        theme: 'blue',
        cssInfoBlock: "tablesorter-no-sort",
        widthFixed: true,
        widgets: ['zebra']
    });

    var data = {"OkPercent": 89.05204460966543, "KoPercent": 10.947955390334572};
    var dataset = [
        {
            "label" : "FAIL",
            "data" : data.KoPercent,
            "color" : "#FF6347"
        },
        {
            "label" : "PASS",
            "data" : data.OkPercent,
            "color" : "#9ACD32"
        }];
    $.plot($("#flot-requests-summary"), dataset, {
        series : {
            pie : {
                show : true,
                radius : 1,
                label : {
                    show : true,
                    radius : 3 / 4,
                    formatter : function(label, series) {
                        return '<div style="font-size:8pt;text-align:center;padding:2px;color:white;">'
                            + label
                            + '<br/>'
                            + Math.round10(series.percent, -2)
                            + '%</div>';
                    },
                    background : {
                        opacity : 0.5,
                        color : '#000'
                    }
                }
            }
        },
        legend : {
            show : true
        }
    });

    // Creates APDEX table
    createTable($("#apdexTable"), {"supportsControllersDiscrimination": true, "overall": {"data": [0.8902416356877323, 500, 1500, "Total"], "isController": false}, "titles": ["Apdex", "T (Toleration threshold)", "F (Frustration threshold)", "Label"], "items": [{"data": [0.0, 500, 1500, "Login POST /login"], "isController": false}, {"data": [1.0, 500, 1500, "TopUp GET /topup-1"], "isController": false}, {"data": [1.0, 500, 1500, "Transfer GET /transfer-1"], "isController": false}, {"data": [1.0, 500, 1500, "TopUp GET /topup-0"], "isController": false}, {"data": [1.0, 500, 1500, "Transfer GET /transfer-0"], "isController": false}, {"data": [1.0, 500, 1500, "History GET /history"], "isController": false}, {"data": [0.9991258741258742, 500, 1500, "Profile GET /profile"], "isController": false}, {"data": [0.9991394148020654, 500, 1500, "TopUp GET /topup"], "isController": false}, {"data": [1.0, 500, 1500, "Transfer GET /transfer"], "isController": false}, {"data": [1.0, 500, 1500, "Profile GET /profile-0"], "isController": false}, {"data": [1.0, 500, 1500, "Profile GET /profile-1"], "isController": false}, {"data": [1.0, 500, 1500, "History GET /history-0"], "isController": false}, {"data": [1.0, 500, 1500, "History GET /history-1"], "isController": false}, {"data": [1.0, 500, 1500, "Login POST /login-1"], "isController": false}, {"data": [1.0, 500, 1500, "Login POST /login-0"], "isController": false}, {"data": [1.0, 500, 1500, "Dashboard GET /dashboard"], "isController": false}, {"data": [1.0, 500, 1500, "Dashboard GET /dashboard-1"], "isController": false}, {"data": [0.9991304347826087, 500, 1500, "Payment GET /payment"], "isController": false}, {"data": [1.0, 500, 1500, "Dashboard GET /dashboard-0"], "isController": false}, {"data": [1.0, 500, 1500, "Payment GET /payment-0"], "isController": false}, {"data": [1.0, 500, 1500, "Payment GET /payment-1"], "isController": false}]}, function(index, item){
        switch(index){
            case 0:
                item = item.toFixed(3);
                break;
            case 1:
            case 2:
                item = formatDuration(item);
                break;
        }
        return item;
    }, [[0, 0]], 3);

    // Create statistics table
    createTable($("#statisticsTable"), {"supportsControllersDiscrimination": true, "overall": {"data": ["Total", 5380, 589, 10.947955390334572, 23.64721189591079, 5, 804, 9.0, 29.0, 124.94999999999982, 303.1899999999996, 60.23017330168823, 1086.9820317922674, 57.208737643298555], "isController": false}, "titles": ["Label", "#Samples", "FAIL", "Error %", "Average", "Min", "Max", "Median", "90th pct", "95th pct", "99th pct", "Transactions/s", "Received", "Sent"], "items": [{"data": ["Login POST /login", 589, 589, 100.0, 44.224108658743624, 13, 785, 16.0, 51.0, 284.0, 401.40000000000055, 6.608473207072974, 134.94646787836032, 11.546113805425904], "isController": false}, {"data": ["TopUp GET /topup-1", 12, 0, 0.0, 73.83333333333333, 7, 273, 27.0, 272.4, 273.0, 273.0, 0.9044998869375142, 5.243272782090902, 0.747272367528454], "isController": false}, {"data": ["Transfer GET /transfer-1", 12, 0, 0.0, 43.41666666666667, 6, 190, 23.5, 158.5000000000001, 190.0, 190.0, 0.922722029988466, 5.348904267589388, 0.7623269896193772], "isController": false}, {"data": ["TopUp GET /topup-0", 12, 0, 0.0, 77.91666666666666, 7, 229, 28.5, 225.10000000000002, 229.0, 229.0, 0.9021199819576003, 1.31441700496166, 0.7453061569688769], "isController": false}, {"data": ["Transfer GET /transfer-0", 12, 0, 0.0, 54.33333333333333, 7, 187, 19.0, 174.40000000000003, 187.0, 187.0, 0.9223674096848578, 1.3439181398923905, 0.7647362605687933], "isController": false}, {"data": ["History GET /history", 574, 0, 0.0, 18.31707317073173, 7, 367, 9.0, 22.0, 46.0, 201.0, 6.695985908099343, 235.35316878200717, 5.660765634660477], "isController": false}, {"data": ["Profile GET /profile", 572, 0, 0.0, 17.786713286713237, 6, 804, 8.0, 18.0, 36.35000000000002, 242.61999999999807, 6.701109431928678, 84.26798872995232, 5.66550173385349], "isController": false}, {"data": ["TopUp GET /topup", 581, 0, 0.0, 18.442340791738403, 6, 501, 8.0, 21.0, 99.49999999999943, 208.89999999999975, 6.615051804622566, 94.48236072170671, 5.578047613287032], "isController": false}, {"data": ["Transfer GET /transfer", 580, 0, 0.0, 17.043103448275854, 6, 316, 8.0, 20.899999999999977, 54.64999999999952, 204.0, 6.6777194436768905, 97.67256426945174, 5.65065129352031], "isController": false}, {"data": ["Profile GET /profile-0", 12, 0, 0.0, 116.83333333333336, 7, 449, 80.5, 376.10000000000025, 449.0, 449.0, 0.9339248190520664, 1.360757646509456, 0.7734064907774924], "isController": false}, {"data": ["Profile GET /profile-1", 12, 0, 0.0, 88.66666666666667, 6, 354, 42.0, 316.5000000000001, 354.0, 354.0, 0.9446587420294418, 5.476068645201921, 0.7804504841376053], "isController": false}, {"data": ["History GET /history-0", 12, 0, 0.0, 51.58333333333333, 6, 293, 16.0, 249.20000000000016, 293.0, 293.0, 0.9324009324009324, 1.3585372960372961, 0.7721445221445222], "isController": false}, {"data": ["History GET /history-1", 12, 0, 0.0, 62.75, 6, 307, 23.0, 275.5000000000001, 307.0, 307.0, 0.9327633113097552, 5.407112320248737, 0.7706228138359891], "isController": false}, {"data": ["Login POST /login-1", 589, 0, 0.0, 19.55178268251269, 6, 340, 9.0, 26.0, 77.5, 262.1000000000007, 6.622963354435361, 125.47016829031405, 5.496281259487479], "isController": false}, {"data": ["Login POST /login-0", 589, 0, 0.0, 24.471986417657014, 5, 444, 8.0, 23.0, 185.0, 279.60000000000036, 6.609140587304615, 9.751796053591265, 6.062469843692142], "isController": false}, {"data": ["Dashboard GET /dashboard", 587, 0, 0.0, 20.047700170357754, 7, 409, 9.0, 19.0, 83.400000000001, 252.96000000000015, 6.627900412126687, 126.52343308939763, 5.613616235250946], "isController": false}, {"data": ["Dashboard GET /dashboard-1", 12, 0, 0.0, 55.49999999999999, 7, 140, 50.0, 127.10000000000005, 140.0, 140.0, 0.9001575275673243, 5.2181006676168336, 0.7436848323456605], "isController": false}, {"data": ["Payment GET /payment", 575, 0, 0.0, 20.0678260869565, 7, 794, 9.0, 22.0, 59.19999999999993, 208.44000000000005, 6.676420045515768, 199.25562452103944, 5.644024168640565], "isController": false}, {"data": ["Dashboard GET /dashboard-0", 12, 0, 0.0, 104.83333333333334, 9, 207, 121.0, 200.10000000000002, 207.0, 207.0, 0.8955892230763489, 1.3049014851854617, 0.7434090230614225], "isController": false}, {"data": ["Payment GET /payment-0", 12, 0, 0.0, 88.91666666666667, 7, 448, 24.5, 370.90000000000026, 448.0, 448.0, 0.9232189567625788, 1.3451588705954762, 0.7645406985690106], "isController": false}, {"data": ["Payment GET /payment-1", 12, 0, 0.0, 68.83333333333334, 7, 345, 18.5, 314.10000000000014, 345.0, 345.0, 0.9285769558152132, 5.382844540741314, 0.7671641646676468], "isController": false}]}, function(index, item){
        switch(index){
            // Errors pct
            case 3:
                item = item.toFixed(2) + '%';
                break;
            // Mean
            case 4:
            // Mean
            case 7:
            // Median
            case 8:
            // Percentile 1
            case 9:
            // Percentile 2
            case 10:
            // Percentile 3
            case 11:
            // Throughput
            case 12:
            // Kbytes/s
            case 13:
            // Sent Kbytes/s
                item = item.toFixed(2);
                break;
        }
        return item;
    }, [[0, 0]], 0, summaryTableHeader);

    // Create error table
    createTable($("#errorsTable"), {"supportsControllersDiscrimination": false, "titles": ["Type of error", "Number of errors", "% in errors", "% in all samples"], "items": [{"data": ["Login should redirect (302)", 589, 100.0, 10.947955390334572], "isController": false}]}, function(index, item){
        switch(index){
            case 2:
            case 3:
                item = item.toFixed(2) + '%';
                break;
        }
        return item;
    }, [[1, 1]]);

        // Create top5 errors by sampler
    createTable($("#top5ErrorsBySamplerTable"), {"supportsControllersDiscrimination": false, "overall": {"data": ["Total", 5380, 589, "Login should redirect (302)", 589, "", "", "", "", "", "", "", ""], "isController": false}, "titles": ["Sample", "#Samples", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors"], "items": [{"data": ["Login POST /login", 589, 589, "Login should redirect (302)", 589, "", "", "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}]}, function(index, item){
        return item;
    }, [[0, 0]], 0);

});
