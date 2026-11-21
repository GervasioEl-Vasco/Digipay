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

    var data = {"OkPercent": 89.08386508659981, "KoPercent": 10.916134913400182};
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
    createTable($("#apdexTable"), {"supportsControllersDiscrimination": true, "overall": {"data": [0.886964448495898, 500, 1500, "Total"], "isController": false}, "titles": ["Apdex", "T (Toleration threshold)", "F (Frustration threshold)", "Label"], "items": [{"data": [0.0, 500, 1500, "Login POST /login"], "isController": false}, {"data": [1.0, 500, 1500, "TopUp GET /topup-1"], "isController": false}, {"data": [1.0, 500, 1500, "Transfer GET /transfer-1"], "isController": false}, {"data": [1.0, 500, 1500, "TopUp GET /topup-0"], "isController": false}, {"data": [1.0, 500, 1500, "Transfer GET /transfer-0"], "isController": false}, {"data": [1.0, 500, 1500, "History GET /history"], "isController": false}, {"data": [0.9989177489177489, 500, 1500, "Profile GET /profile"], "isController": false}, {"data": [0.9989384288747346, 500, 1500, "TopUp GET /topup"], "isController": false}, {"data": [0.9989339019189766, 500, 1500, "Transfer GET /transfer"], "isController": false}, {"data": [1.0, 500, 1500, "Profile GET /profile-0"], "isController": false}, {"data": [1.0, 500, 1500, "Profile GET /profile-1"], "isController": false}, {"data": [1.0, 500, 1500, "History GET /history-0"], "isController": false}, {"data": [1.0, 500, 1500, "History GET /history-1"], "isController": false}, {"data": [0.9895615866388309, 500, 1500, "Login POST /login-1"], "isController": false}, {"data": [0.9780793319415448, 500, 1500, "Login POST /login-0"], "isController": false}, {"data": [1.0, 500, 1500, "Dashboard GET /dashboard"], "isController": false}, {"data": [1.0, 500, 1500, "Dashboard GET /dashboard-1"], "isController": false}, {"data": [1.0, 500, 1500, "Payment GET /payment"], "isController": false}, {"data": [1.0, 500, 1500, "Dashboard GET /dashboard-0"], "isController": false}, {"data": [1.0, 500, 1500, "Payment GET /payment-0"], "isController": false}, {"data": [1.0, 500, 1500, "Payment GET /payment-1"], "isController": false}]}, function(index, item){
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
    createTable($("#statisticsTable"), {"supportsControllersDiscrimination": true, "overall": {"data": ["Total", 4388, 479, 10.916134913400182, 144.6087055606206, 55, 5291, 108.0, 196.0999999999999, 272.10000000000036, 545.329999999999, 49.031219970053854, 908.1527877392618, 47.897687711606366], "isController": false}, "titles": ["Label", "#Samples", "FAIL", "Error %", "Average", "Min", "Max", "Median", "90th pct", "95th pct", "99th pct", "Transactions/s", "Received", "Sent"], "items": [{"data": ["Login POST /login", 479, 479, 100.0, 283.0668058455117, 139, 5291, 184.0, 370.0, 507.0, 3445.999999999993, 5.352314121617092, 113.73678420480702, 9.565378073530068], "isController": false}, {"data": ["TopUp GET /topup-1", 12, 0, 0.0, 115.91666666666666, 57, 344, 86.0, 313.10000000000014, 344.0, 344.0, 0.7418856259659968, 4.451313755795981, 0.6303129829984544], "isController": false}, {"data": ["Transfer GET /transfer-1", 12, 0, 0.0, 95.58333333333334, 57, 182, 80.0, 180.5, 182.0, 182.0, 0.7504221124382465, 4.503265508723657, 0.6375656619348383], "isController": false}, {"data": ["TopUp GET /topup-0", 12, 0, 0.0, 130.08333333333337, 55, 223, 116.5, 222.4, 223.0, 223.0, 0.741839762611276, 1.2815571680267064, 0.6302740170623146], "isController": false}, {"data": ["Transfer GET /transfer-0", 12, 0, 0.0, 143.25, 58, 435, 109.0, 374.10000000000025, 435.0, 435.0, 0.7503751875937968, 1.2963024480990495, 0.6397241589544772], "isController": false}, {"data": ["History GET /history", 463, 0, 0.0, 129.8920086393089, 94, 449, 116.0, 161.0, 203.5999999999999, 353.7600000000002, 5.696148026032504, 204.71773051022353, 4.976055878843054], "isController": false}, {"data": ["Profile GET /profile", 462, 0, 0.0, 113.43939393939397, 76, 584, 99.0, 144.0, 205.84999999999997, 346.0600000000002, 5.728456292622442, 75.06143928239305, 5.0045528518288895], "isController": false}, {"data": ["TopUp GET /topup", 471, 0, 0.0, 121.46072186836521, 79, 1107, 103.0, 163.00000000000006, 238.9999999999999, 400.67999999999984, 5.671555523444837, 83.81713429153722, 4.941373794342894], "isController": false}, {"data": ["Transfer GET /transfer", 469, 0, 0.0, 115.40298507462687, 80, 617, 103.0, 147.0, 185.5, 332.0000000000001, 5.6780348430368415, 85.98344392032591, 4.964177929666218], "isController": false}, {"data": ["Profile GET /profile-0", 12, 0, 0.0, 171.58333333333334, 62, 450, 134.5, 400.50000000000017, 450.0, 450.0, 0.7604080856726443, 1.3136346714403395, 0.6475350104556111], "isController": false}, {"data": ["Profile GET /profile-1", 12, 0, 0.0, 113.66666666666667, 57, 229, 114.5, 200.5000000000001, 229.0, 229.0, 0.7696254489481785, 4.6185042810415595, 0.6538809966649564], "isController": false}, {"data": ["History GET /history-0", 12, 0, 0.0, 158.75000000000003, 71, 240, 156.0, 232.50000000000003, 240.0, 240.0, 0.7574323044877864, 1.3084938932020451, 0.6450009467903806], "isController": false}, {"data": ["History GET /history-1", 12, 0, 0.0, 148.0, 57, 320, 123.5, 313.70000000000005, 320.0, 320.0, 0.7595417431483006, 4.557621328881575, 0.6453137856826382], "isController": false}, {"data": ["Login POST /login-1", 479, 0, 0.0, 134.1085594989561, 57, 1037, 107.0, 160.0, 301.0, 836.3999999999996, 5.5912221314345745, 109.05170959422784, 4.771009943679235], "isController": false}, {"data": ["Login POST /login-0", 479, 0, 0.0, 148.72025052192063, 55, 4774, 73.0, 131.0, 297.0, 2454.999999999991, 5.357642190034114, 9.354060787288184, 5.003204780912701], "isController": false}, {"data": ["Dashboard GET /dashboard", 474, 0, 0.0, 124.14135021097044, 86, 484, 107.0, 160.5, 216.0, 436.25, 5.641178220767628, 110.88039971362689, 4.936170410592085], "isController": false}, {"data": ["Dashboard GET /dashboard-1", 12, 0, 0.0, 129.0, 65, 319, 108.0, 291.7000000000001, 319.0, 319.0, 0.7347538574577516, 4.409240677810433, 0.6242537656135194], "isController": false}, {"data": ["Payment GET /payment", 468, 0, 0.0, 130.1965811965813, 90, 463, 115.0, 161.0, 238.1499999999994, 394.1, 5.702518612387138, 174.08454271329612, 4.98027955135313], "isController": false}, {"data": ["Dashboard GET /dashboard-0", 12, 0, 0.0, 122.99999999999999, 57, 341, 90.0, 323.30000000000007, 341.0, 341.0, 0.7351589781290203, 1.2700158518654658, 0.6274696746921522], "isController": false}, {"data": ["Payment GET /payment-0", 12, 0, 0.0, 180.50000000000003, 57, 343, 198.0, 325.30000000000007, 343.0, 343.0, 0.7510796770357389, 1.297519481129123, 0.6395912874757463], "isController": false}, {"data": ["Payment GET /payment-1", 12, 0, 0.0, 142.58333333333337, 67, 225, 153.5, 218.70000000000002, 225.0, 225.0, 0.7511266900350526, 4.507493662368552, 0.6381642776664997], "isController": false}]}, function(index, item){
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
    createTable($("#errorsTable"), {"supportsControllersDiscrimination": false, "titles": ["Type of error", "Number of errors", "% in errors", "% in all samples"], "items": [{"data": ["Login should redirect (302)", 479, 100.0, 10.916134913400182], "isController": false}]}, function(index, item){
        switch(index){
            case 2:
            case 3:
                item = item.toFixed(2) + '%';
                break;
        }
        return item;
    }, [[1, 1]]);

        // Create top5 errors by sampler
    createTable($("#top5ErrorsBySamplerTable"), {"supportsControllersDiscrimination": false, "overall": {"data": ["Total", 4388, 479, "Login should redirect (302)", 479, "", "", "", "", "", "", "", ""], "isController": false}, "titles": ["Sample", "#Samples", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors", "Error", "#Errors"], "items": [{"data": ["Login POST /login", 479, 479, "Login should redirect (302)", 479, "", "", "", "", "", "", "", ""], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}, {"data": [], "isController": false}]}, function(index, item){
        return item;
    }, [[0, 0]], 0);

});
