require('./bootstrap');
import axios from "axios";
//import Vue from 'vue';
//import store from './store';
//import Konto from "./components/Konto";

window.iAxios = axios.create({
    ...axios.defaults,
    baseURL: 'http://konto.test/api',
    headers: {
        ...axios.defaults.headers,
        common: {
            ...axios.defaults.headers.common,
            ['X-Requested-With']: 'XMLHttpRequest',
        },
    },
    timeout: 5000,
    responseType: 'json',
    withCredentials: true,
    maxRedirects: 5,
});
import Edit from "L@/Edit";
window.Edit = global.Edit = new Edit;
/*
$(document).ready(() => {
    if($("#app").is(':visible')) {
        new Vue({
            el: '#app',
            store,
            components: { Konto }
        });
    }
});
*/
