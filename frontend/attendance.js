const SESSIONS = 6;

// Update a single row
function updateRow(row) {
    const presentBoxes = row.querySelectorAll('input.present');
    const partBoxes = row.querySelectorAll('input.participated');

    let presentCount = 0;
    presentBoxes.forEach(b => { if(b.checked) presentCount++; });
    let partCount = 0;
    partBoxes.forEach(b => { if(b.checked) partCount++; });

    const absences = SESSIONS - presentCount;

    row.querySelector('.absences').textContent = absences;
    row.querySelector('.parts').textContent = partCount;

    row.classList.remove('row-good','row-warning','row-bad');
    if(absences < 3) row.classList.add('row-good');
    else if(absences <= 4) row.classList.add('row-warning');
    else row.classList.add('row-bad');

    let msg = "";
    if(absences < 3) msg = partCount>=4 ? "Good attendance - Excellent participation" : "Good attendance - You need to participate more";
    else if(absences <=4) msg = "Warning - attendance low - " + (partCount>=4?"Excellent participation":"You need to participate more");
    else msg = "Excluded - too many absences - " + (partCount>=4?"Excellent participation":"You need to participate more");

    row.querySelector('.msg').textContent = msg;
}

// Initialize table
function initTable() {
    const rows = document.querySelectorAll('#attendanceTable tbody tr');
    rows.forEach(row=>{
        row.querySelectorAll('input[type="checkbox"]').forEach(box=>{
            box.addEventListener('change',()=>updateRow(row));
        });
        updateRow(row);
    });
}

// Show report
document.getElementById('showReportBtn').addEventListener('click',()=>{
    const rows = document.querySelectorAll('#attendanceTable tbody tr');
    const totalStudents = rows.length;
    document.getElementById('totalStudents').textContent = totalStudents;

    let totalPresent = 0;
    let totalParticipated = 0;
    let sessionPresence = Array(SESSIONS).fill(0);
    let sessionParticipation = Array(SESSIONS).fill(0);

    rows.forEach(row=>{
        row.querySelectorAll('input.present').forEach((b,i)=>{ if(b.checked){ sessionPresence[i]++; totalPresent++; }});
        row.querySelectorAll('input.participated').forEach((b,i)=>{ if(b.checked){ sessionParticipation[i]++; totalParticipated++; }});
    });

    document.getElementById('totalPresent').textContent = totalPresent;
    document.getElementById('totalParticipated').textContent = totalParticipated;

    const ctx = document.getElementById('reportChart').getContext('2d');
    new Chart(ctx,{
        type:'bar',
        data:{
            labels:["S1","S2","S3","S4","S5","S6"],
            datasets:[
                {label:"Presence",data:sessionPresence,backgroundColor:"#4caf50"},
                {label:"Participation",data:sessionParticipation,backgroundColor:"#ff9800"}
            ]
        },
        options:{
            responsive:true,
            plugins:{legend:{position:"top"},title:{display:true,text:"Attendance & Participation per Session"}},
            scales:{y:{beginAtZero:true,precision:0,max:totalStudents}}
        }
    });

    document.getElementById('reportSection').style.display='block';
});

// jQuery: highlight row, click message
$(document).ready(function(){
    initTable();

    $("#attendanceTable tbody tr").hover(
        function(){ $(this).css("background-color","#e0f7fa"); },
        function(){ $(this).css("background-color",""); }
    );

    $("#attendanceTable tbody tr").click(function(){
        const last = $(this).find("td.name-col").first().text();
        const first = $(this).find("td.name-col").last().text();
        const abs = $(this).find(".absences").text();
        alert(`${first} ${last} - Absences: ${abs}`);
    });

    // Highlight Excellent Students
    $("#highlightGood").click(function(){
        $("#attendanceTable tbody tr").each(function(){
            const abs = parseInt($(this).find(".absences").text());
            if(abs < 3){
                $(this).fadeOut(200).fadeIn(200);
                $(this).css("background-color","#c8e6c9");
            }
        });
    });

    // Reset Colors
    $("#resetColors").click(function(){
        $("#attendanceTable tbody tr").css("background-color","");
    });

    // Search
    $("#searchName").on("keyup",function(){
        const val = $(this).val().toLowerCase();
        $("#attendanceTable tbody tr").filter(function(){
            const last = $(this).find("td.name-col").first().text().toLowerCase();
            const first = $(this).find("td.name-col").last().text().toLowerCase();
            $(this).toggle(last.includes(val) || first.includes(val));
        });
    });

    // Sort Absences Asc
    $("#sortAbs").click(function(){
        let rows = $("#attendanceTable tbody tr").get();
        rows.sort((a,b)=>parseInt($(a).find(".absences").text()) - parseInt($(b).find(".absences").text()));
        $.each(rows,function(idx,row){ $("#attendanceTable tbody").append(row); });
    });

    // Sort Participation Desc
    $("#sortPart").click(function(){
        let rows = $("#attendanceTable tbody tr").get();
        rows.sort((a,b)=>parseInt($(b).find(".parts").text()) - parseInt($(a).find(".parts").text()));
        $.each(rows,function(idx,row){ $("#attendanceTable tbody").append(row); });
    });
});
