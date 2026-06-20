import { db } from "./firebase-config.js";

import {
    collection,
    addDoc,
    getDocs,
    deleteDoc,
    doc,
    serverTimestamp,
    query,
    orderBy
}
from "https://www.gstatic.com/firebasejs/12.0.0/firebase-firestore.js";

// =====================
// LOGIN
// =====================

const ADMIN_USERNAME = "admin";
const ADMIN_PASSWORD = "admin123";

window.login = function(){

    const username =
        document.getElementById(
            "username"
        ).value;

    const password =
        document.getElementById(
            "password"
        ).value;

    if(
        username === ADMIN_USERNAME &&
        password === ADMIN_PASSWORD
    ){

        sessionStorage.setItem(
            "login",
            "true"
        );

        tampilkanDashboard();

    }else{

        alert(
            "Username atau password salah"
        );

    }

}

// =====================
// LOGOUT
// =====================

window.logout = function(){

    sessionStorage.removeItem(
        "login"
    );

    location.reload();

}

// =====================
// AUTO LOGIN
// =====================

window.addEventListener(
    "load",
    () => {

        if(
            sessionStorage.getItem(
                "login"
            ) === "true"
        ){

            tampilkanDashboard();

        }

    }
);

// =====================
// DASHBOARD
// =====================

function tampilkanDashboard(){

    document.getElementById(
        "loginPage"
    ).style.display = "none";

    document.getElementById(
        "dashboardPage"
    ).style.display = "block";

    tampilkanData();

    updateStatistik();

}

// =====================
// SIMPAN DATA
// =====================

window.simpanKegiatan =
async function(){

    const tanggal =
        document.getElementById(
            "tanggal"
        ).value;

    const jam =
        document.getElementById(
            "jam"
        ).value;

    const kegiatan =
        document.getElementById(
            "kegiatan"
        ).value;

    const keterangan =
        document.getElementById(
            "keterangan"
        ).value;

    if(
        tanggal === "" ||
        kegiatan === ""
    ){

        alert(
            "Lengkapi data terlebih dahulu"
        );

        return;

    }

    try{

        await addDoc(
            collection(
                db,
                "kegiatan"
            ),
            {
                tanggal,
                jam,
                kegiatan,
                keterangan,
                petugas:
                    "SALMON WALU LOGO",
                createdAt:
                    serverTimestamp()
            }
        );

        alert(
            "Data berhasil disimpan"
        );

        resetForm();

        tampilkanData();

        updateStatistik();

    }catch(error){

        console.error(error);

        alert(
            "Gagal menyimpan data"
        );

    }

}

// =====================
// RESET FORM
// =====================

function resetForm(){

    document.getElementById(
        "tanggal"
    ).value = "";

    document.getElementById(
        "jam"
    ).value = "";

    document.getElementById(
        "kegiatan"
    ).value = "";

    document.getElementById(
        "keterangan"
    ).value = "";

}

// =====================
// TAMPILKAN DATA
// =====================

async function tampilkanData(){

    const tabel =
        document.getElementById(
            "tabelKegiatan"
        );

    tabel.innerHTML = "";

    const q =
        query(
            collection(
                db,
                "kegiatan"
            ),
            orderBy(
                "createdAt",
                "desc"
            )
        );

    const snapshot =
        await getDocs(q);

    let no = 1;

    snapshot.forEach(
        (dataDoc)=>{

        const item =
            dataDoc.data();

        tabel.innerHTML += `

        <tr>

            <td>${no++}</td>

            <td>${item.tanggal}</td>

            <td>${item.jam}</td>

            <td>${item.kegiatan}</td>

            <td>${item.keterangan}</td>

            <td>

                <button
                class="btn btn-danger btn-sm"
                onclick="hapusData('${dataDoc.id}')">

                Hapus

                </button>

            </td>

        </tr>

        `;

    });

}

// =====================
// HAPUS DATA
// =====================

window.hapusData =
async function(id){

    const konfirmasi =
        confirm(
            "Hapus data?"
        );

    if(!konfirmasi){
        return;
    }

    try{

        await deleteDoc(
            doc(
                db,
                "kegiatan",
                id
            )
        );

        tampilkanData();

        updateStatistik();

    }catch(error){

        console.error(error);

    }

}

// =====================
// STATISTIK
// =====================

async function updateStatistik(){

    const snapshot =
        await getDocs(
            collection(
                db,
                "kegiatan"
            )
        );

    const total =
        snapshot.size;

    const totalEl =
        document.getElementById(
            "totalKegiatan"
        );

    if(totalEl){

        totalEl.innerText =
            total;

    }

    const bulanEl =
        document.getElementById(
            "bulanAktif"
        );

    if(bulanEl){

        bulanEl.innerText =
            new Date()
            .toLocaleDateString(
                "id-ID",
                {
                    month:"long",
                    year:"numeric"
                }
            );

    }

}

// =====================
// FILTER BULAN
// =====================

window.filterBulanan =
async function(){

    const filter =
        document.getElementById(
            "filterBulan"
        ).value;

    const tabel =
        document.getElementById(
            "tabelKegiatan"
        );

    tabel.innerHTML = "";

    const snapshot =
        await getDocs(
            collection(
                db,
                "kegiatan"
            )
        );

    let no = 1;

    snapshot.forEach(
        (dataDoc)=>{

        const item =
            dataDoc.data();

        if(
            item.tanggal
            .startsWith(
                filter
            )
        ){

            tabel.innerHTML += `

            <tr>

                <td>${no++}</td>

                <td>${item.tanggal}</td>

                <td>${item.jam}</td>

                <td>${item.kegiatan}</td>

                <td>${item.keterangan}</td>

                <td>

                    <button
                    class="btn btn-danger btn-sm"
                    onclick="hapusData('${dataDoc.id}')">

                    Hapus

                    </button>

                </td>

            </tr>

            `;

        }

    });

}

// =====================
// CETAK
// =====================

window.cetakLaporan =
function(){

    window.print();

}