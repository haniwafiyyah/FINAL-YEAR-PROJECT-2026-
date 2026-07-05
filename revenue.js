let trendChart = null;
let currentRevenueData = null;
let pieChart = null;
let roomChart=null;
let serviceChart=null;

$('#viewBy').change(function(){

    let type = $(this).val();

    $('#monthPicker').parent().hide();
    $('#yearContainer').hide();
    $('#customContainer').hide();
    $('#customContainer2').hide();

    if(type=="monthly"){
        $('#monthPicker').parent().show();
    }

    if(type=="yearly"){
        $('#yearContainer').show();
    }

    if(type=="custom"){
        $('#customContainer').show();
        $('#customContainer2').show();
    }
});

$('#btnApplyFilter').click(function(){

    $.ajax({

        url:'/profit-analysis/filter',

        method:'GET',

        data:{
            viewBy:$('#viewBy').val(),
            month:$('#monthPicker').val(),
            year:$('#yearPicker').val(),
            from:$('#fromDate').val(),
            to:$('#toDate').val()
        },

        success:function(res){

            $('#totalRevenue').text(
                "RM " +
                Number(res.totalRevenue).toFixed(2)
            );

            $('#paidRevenue').text(
                "RM " +
                Number(res.paidRevenue).toFixed(2)
            );

            $('#pendingRevenue').text(
                "RM " +
                Number(res.pendingRevenue).toFixed(2)
            );

            $('#totalInvoices').text(
                res.totalInvoices
            );

            $('#totalServices').text(
                res.totalServices
            );

            $("#roomGrandPaid").text(
                "RM " + Number(res.roomGrandTotal.paid).toFixed(2)
            );

            $("#roomGrandPending").text(
                "RM " + Number(res.roomGrandTotal.pending).toFixed(2)
            );

            $("#roomGrandTotal").text(
                "RM " + Number(res.roomGrandTotal.total).toFixed(2)
            );

            $("#serviceGrandPaid").text(
                "RM " + Number(res.serviceGrandTotal.paid).toFixed(2)
            );

            $("#serviceGrandPending").text(
                "RM " + Number(res.serviceGrandTotal.pending).toFixed(2)
            );

            $("#serviceGrandTotal").text(
                "RM " + Number(res.serviceGrandTotal.total).toFixed(2)
            );

            // Gantikan blok kod yang mengakses res.highestRoom, res.popularService, dll dengan ini:

$("#highestRoomName").text(
    res.highestRoom ? res.highestRoom.room_category : "-"
);

$("#highestRoomRevenue").text(
    "RM " + Number(res.highestRoom ? res.highestRoom.revenue : 0).toFixed(2)
);

$("#popularServiceName").text(
    res.popularService ? res.popularService.service_name : "-"
);

$("#popularServiceSold").text(
    (res.popularService ? res.popularService.sold : 0) + " Sold"
);

$("#collectionRate").text(
    (res.collectionRate || 0) + "%"
);

$("#outstandingRevenue").text(
    "RM " + Number(res.outstandingRevenue || 0).toFixed(2)
);

$("#bestMonth").text(
    res.bestMonth ? res.bestMonth.month : "-"
);

$("#highestPendingRoom").text(
    res.highestPendingRoom ? res.highestPendingRoom.room_category : "-"
);

$("#highestPendingValue").text(
    "RM " + Number(res.highestPendingRoom ? res.highestPendingRoom.pending : 0).toFixed(2)
);

            renderRoomChart(res);
            renderServiceChart(res);
            renderPieChart(res);
            renderTrendChart(res);
            currentRevenueData=res;

            //Room Table
            let roomHTML = "";
            res.roomBreakdown.forEach(room=>{
                roomHTML += `

                <tr>
                    <td>${room.room_category}</td>
                    <td class="paid">
                        RM ${Number(room.paid).toFixed(2)}
                    </td>
                    <td class="pending">
                        RM ${Number(room.pending).toFixed(2)}
                    </td>
                    <td>
                        <strong>
                            RM ${Number(room.total).toFixed(2)}
                        </strong>
                    </td>
                </tr>
                `;
            });
            $("#roomTableBody").html(roomHTML);

            //Service Table
            let serviceHTML = "";
            res.serviceBreakdown.forEach(service=>{
                serviceHTML += `
                <tr>
                    <td>${service.category_name}</td>
                    <td class="paid">
                        RM ${Number(service.paid).toFixed(2)}
                    </td>
                    <td class="pending">
                        RM ${Number(service.pending).toFixed(2)}
                    </td>
                    <td>
                        <strong>
                            RM ${Number(service.total).toFixed(2)}
                        </strong>
                    </td>
                </tr>
                `;
            });
            $("#serviceTableBody").html(serviceHTML);
        }
    });
});

function renderRoomChart(data){

    if(roomChart){

        roomChart.destroy();

    }

    roomChart = new Chart(
        document.getElementById("roomChart"),

        {
            type:"bar",

            data:{

                labels:data.roomBreakdown.map(
                    x=>x.room_category
                ),

                datasets:[
                    {
                        label:"Paid",
                        data:data.roomBreakdown.map(
                            x=>x.paid
                        )

                    },

                    {
                        label:"Pending",
                        data:data.roomBreakdown.map(
                            x=>x.pending
                        )
                    }
                ]
            },
            options:{
                responsive:true,

                plugins:{
                    legend:{
                        position:"bottom"
                    }
                }
            }
        }
    );
}

function renderServiceChart(data){

    if(serviceChart){
        serviceChart.destroy();
    }

    serviceChart = new Chart(

        document.getElementById("serviceChart"),
        {
            type:"bar",
            data:{

                labels:data.serviceBreakdown.map(
                    x=>x.category_name
                ),

                datasets:[
                    {
                        label:"Paid",

                        data:data.serviceBreakdown.map(
                            x=>x.paid
                        )
                    },

                    {
                        label:"Pending",

                        data:data.serviceBreakdown.map(
                            x=>x.pending
                        )
                    }
                ]
            },
            options:{
                responsive:true,

                plugins:{
                    legend:{
                        position:"bottom"
                    }
                }
            }
        }
    );
}

function hideAllViews(){
    $("#tableView").hide();
    $("#barChartView").hide();
    $("#pieChartView").hide();
    $("#trendChartView").hide();
    $(".view-toggle button").removeClass("active");
}

$("#btnTableView").click(function(){
    hideAllViews();
    $("#tableView").show();
    $(this).addClass("active");
});

$("#btnBarChart").click(function(){
    hideAllViews();
    $("#barChartView").show();
    $(this).addClass("active");
});

$("#btnPieChart").click(function(){
    hideAllViews();
    $("#pieChartView").show();
    $(this).addClass("active");
});

$("#btnTrendChart").click(function(){
    hideAllViews();
    $("#trendChartView").show();
    $(this).addClass("active");
});

function renderPieChart(data)
{
    if(pieChart){
        pieChart.destroy();
    }

    let labels = [];
    let values = [];

    if($("#pieType").val()=="room")
    {
        data.roomBreakdown.forEach(item=>{
            labels.push(item.room_category);
            values.push(item.total);
        });
    }

    else
    {
        data.serviceBreakdown.forEach(item=>{
            labels.push(item.category_name);
            values.push(item.total);
        });
    }

    pieChart = new Chart(
        document.getElementById("pieChart"),
        {
            type:"pie",
            data:{
                labels:labels,

                datasets:[{
                    data:values
                }]
            },

            options:{
                responsive:true,

                plugins:{
                    legend:{
                        position:"bottom"

                    }
                }
            }
        }
    );
}

$("#pieType").change(function(){
    renderPieChart(currentRevenueData);
});

function renderTrendChart(data)
{
    console.log("Trend Data:");
    console.log(data.trendData);

    if(trendChart)
    {
        trendChart.destroy();
    }
    let labels = [];
    let values = [];

    if(data.trendData && data.trendData.length > 0){
        data.trendData.forEach(item=>{

            labels.push(item.label);
            values.push(item.revenue);
        });

    }

    trendChart = new Chart(

        document.getElementById("trendChart"),
        {
            type:"line",

            data:{
                labels:labels,

                datasets:[{
                    label:"Revenue",
                    data:values,
                    borderColor:"#c5a059",
                    backgroundColor:"rgba(197,160,89,0.2)",
                    fill:true,
                    tension:0.3
                }]
            },
            options:{
                responsive:true,

                plugins:{

                    legend:{
                        position:"bottom"
                    },

                    title:{
                        display:true,
                        text:"Revenue Trend"
                    }
                }
            }
        }
    );
}

$("#btnDownloadPdf").click(function(e){

    e.preventDefault();

    $("#pdfModal").css("display","flex");

});

$("#btnDownloadPdf").click(function(e){

    e.preventDefault();

    let url =
        "/profit-analysis/pdf?" +

        $.param({
            viewBy:$("#viewBy").val(),
            month:$("#monthPicker").val(),
            year:$("#yearPicker").val(),
            from:$("#fromDate").val(),
            to:$("#toDate").val()
        });

    window.open(url,"_blank");
});