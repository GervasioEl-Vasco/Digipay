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

    var data = {"OkPercent": 100.0, "KoPercent": 0.0};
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
    createTable($("#apdexTable"), {"supportsControllersDiscrimination": true, "overall": {"data": [0.9996661473403071, 500, 1500, "Total"], "isController": false}, "titles": ["Apdex", "T (Toleration threshold)", "F (Frustration threshold)", "Label"], "items": [{"data": [0.9969325153374233, 500, 1500, "Login POST /login"], "isController": false}, {"data": [1.0, 500, 1500, "TopUp GET /topup-1"], "isController": false}, {"data": [1.0, 500, 1500, "Transfer GET /transfer-1"], "isController": false}, {"data": [1.0, 500, 1500, "TopUp GET /topup-0"], "isController": false}, {"data": [1.0, 500, 1500, "Transfer GET /transfer-0"], "isController": false}, {"data": [1.0, 500, 1500, "History GET /history"], "isController": false}, {"data": [1.0, 500, 1500, "Profile GET /profile"], "isController": false}, {"data": [1.0, 500, 1500, "TopUp GET /topup"], "isController": false}, {"data": [1.0, 500, 1500, "Transfer GET /transfer"], "isController": false}, {"data": [1.0, 500, 1500, "Profile GET /profile-0"], "isController": false}, {"data": [1.0, 500, 1500, "Profile GET /profile-1"], "isController": false}, {"data": [1.0, 500, 1500, "History GET /history-0"], "isController": false}, {"data": [1.0, 500, 1500, "History GET /history-1"], "isController": false}, {"data": [1.0, 500, 1500, "Login POST /login-1"], "isController": false}, {"data": [1.0, 500, 1500, "Login POST /login-0"], "isController": false}, {"data": [1.0, 500, 1500, "Dashboard GET /dashboard"], "isController": false}, {"data": [1.0, 500, 1500, "Dashboard GET /dashboard-1"], "isController": false}, {"data": [1.0, 500, 1500, "Payment GET /payment"], "isController": false}, {"data": [1.0, 500, 1500, "Dashboard GET /dashboard-0"], "isController": false}, {"data": [1.0, 500, 1500, "Payment GET /payment-0"], "isController": false}, {"data": [1.0, 500, 1500, "Payment GET /payment-1"], "isController": false}]}, function(index, item){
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
    createTable($("#statisticsTable"), {"supportsControllersDiscrimination": true, "overall": {"data": ["Total", 4493, 0, 0.0, 124.47318050300457, 52, 732, 103.0, 200.0, 247.0, 367.300000000002, 50.29608982324165, 930.419809822458, 50.880162331665375], "isController": false}, "titles": ["Label", "#Samples", "FAIL", "Error %", "Average", "Min", "Max", "Median", "90th pct", "95th pct", "99th pct", "Transactions/s", "Received", "Sent"], "items": [{"data": ["Login POST /login", 489, 0, 0.0, 204.77914110429478, 118, 732, 174.0, 315.0, 397.5, 491.1, 5.474023575242637, 116.29295996070792, 10.118399197926811], "isController": false}, {"data": ["TopUp GET /topup-1", 13, 0, 0.0, 94.69230769230768, 54, 226, 64.0, 212.39999999999998, 226.0, 226.0, 1.2301286903860713, 7.381973439865632, 1.082369091833838], "isController": false}, {"data": ["Transfer GET /transfer-1", 13, 0, 0.0, 81.46153846153847, 53, 234, 65.0, 179.59999999999997, 234.0, 234.0, 1.2245666917859834, 7.348044078513564, 1.0774751848624717], "isController": false}, {"data": ["TopUp GET /topup-0", 13, 0, 0.0, 110.3076923076923, 55, 241, 58.0, 238.6, 241.0, 241.0, 1.2434241989478718, 2.14806387494022, 1.094067581300813], "isController": false}, {"data": ["Transfer GET /transfer-0", 13, 0, 0.0, 104.92307692307692, 53, 243, 66.0, 219.79999999999998, 243.0, 243.0, 1.2296632614453271, 2.124291317867953, 1.0855620979947032], "isController": false}, {"data": ["History GET /history", 473, 0, 0.0, 127.16067653276941, 83, 470, 109.0, 186.20000000000005, 237.29999999999995, 294.52, 5.52499094742498, 198.49301546384226, 5.005745464951933], "isController": false}, {"data": ["Profile GET /profile", 470, 0, 0.0, 112.53829787234035, 60, 456, 96.0, 169.90000000000003, 203.89999999999998, 309.9000000000002, 5.53019249776439, 72.54651254074105, 5.011311799165765], "isController": false}, {"data": ["TopUp GET /topup", 482, 0, 0.0, 117.56639004149383, 59, 411, 99.0, 169.7, 232.69999999999993, 298.34000000000003, 5.523279131859695, 81.70533749871086, 4.9909128558046], "isController": false}, {"data": ["Transfer GET /transfer", 481, 0, 0.0, 114.6403326403326, 60, 326, 99.0, 162.8, 201.79999999999995, 270.50000000000017, 5.551195642138307, 84.13866754714478, 5.032675757807451], "isController": false}, {"data": ["Profile GET /profile-0", 13, 0, 0.0, 134.46153846153845, 52, 297, 93.0, 271.0, 297.0, 297.0, 1.1614401858304297, 2.0064332897793262, 1.0241996951219512], "isController": false}, {"data": ["Profile GET /profile-1", 13, 0, 0.0, 85.38461538461539, 55, 229, 64.0, 187.39999999999998, 229.0, 229.0, 1.1623748211731044, 6.9753840586999285, 1.0227536268329758], "isController": false}, {"data": ["History GET /history-0", 13, 0, 0.0, 101.61538461538461, 58, 245, 77.0, 217.79999999999998, 245.0, 245.0, 1.184078695691775, 2.0455421998815924, 1.044163146689134], "isController": false}, {"data": ["History GET /history-1", 13, 0, 0.0, 130.23076923076923, 53, 234, 87.0, 233.2, 234.0, 234.0, 1.1670706526618189, 7.0030376099739655, 1.0268854082502918], "isController": false}, {"data": ["Login POST /login-1", 489, 0, 0.0, 112.86707566462172, 56, 335, 98.0, 157.0, 196.0, 286.0, 5.501985890612869, 107.28146193264287, 4.861331355412537], "isController": false}, {"data": ["Login POST /login-0", 489, 0, 0.0, 91.71370143149285, 53, 449, 69.0, 154.0, 254.5, 324.1000000000005, 5.480342493387726, 9.567758036294661, 5.287871204946878], "isController": false}, {"data": ["Dashboard GET /dashboard", 485, 0, 0.0, 118.99587628865997, 79, 321, 100.0, 181.0, 233.2999999999999, 290.9599999999998, 5.511927356206885, 108.39051321655056, 5.001377093964155], "isController": false}, {"data": ["Dashboard GET /dashboard-1", 13, 0, 0.0, 76.76923076923077, 56, 197, 69.0, 150.99999999999994, 197.0, 197.0, 1.2652068126520681, 7.591335918491484, 1.1132337287104623], "isController": false}, {"data": ["Payment GET /payment", 479, 0, 0.0, 125.20041753653445, 82, 436, 110.0, 177.0, 236.0, 320.5999999999999, 5.556844547563805, 169.58948122099767, 5.032922165023201], "isController": false}, {"data": ["Dashboard GET /dashboard-0", 13, 0, 0.0, 106.30769230769232, 53, 232, 71.0, 227.6, 232.0, 232.0, 1.264960591612338, 2.1852688345334244, 1.1179583353605138], "isController": false}, {"data": ["Payment GET /payment-0", 13, 0, 0.0, 135.07692307692307, 55, 233, 169.0, 227.4, 233.0, 233.0, 1.2096398995068391, 2.089700177956639, 1.0667039348190193], "isController": false}, {"data": ["Payment GET /payment-1", 13, 0, 0.0, 111.69230769230768, 54, 270, 75.0, 259.2, 270.0, 270.0, 1.1889518931772451, 7.134872444896653, 1.0461383356959941], "isController": false}]}, function(index, item){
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
    createTable($("#errorsTable"), {"supportsControllersDiscrimination": false, "titles": ["Type of error", "Number of errors", "% in errors", "% in all samples"], "items": []}, function(index, item){
        switch(index){
            case 2:
            case 3:
                item = item.toFixed(2) + '%';
                break;
        }
        return item;
    }, [[1, 1]]);

        // Create top5 errors by sampler
    createTable($("#top5ErrorsBySamplerTable"), {"supportsControllersDiscrimination": false, "overall": {"data": ["Total", 4493, 0, "", "", "", "", "", "", "", "", "", ""], "isController": false}, "titles": ["Sample", "#Samples", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors"], "items": [{"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}]}, function(index, item){
        return item;
    }, [[0, 0]], 0);

});
