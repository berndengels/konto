<template>
	<div class="mt-3 ms-0 p-0">
		<h5>{{ dates.length }} Daten</h5>
		<div class="row">
			<div class="col">
				<h6>Einnahmen / Ausgaben</h6>
				<v-chart ref="chartEinnahmenAusgaben"
					 :option="optionEinnahmenAusgaben"
					 autoresize
					 @click="selectedFinance"
				/>
			</div>
			<div class="col-2">
				<div v-if="currentCourses" class="panel">
					<h5>{{ currentCourses.length }} Kurse</h5>
					<ul class="list-unstyled">
						<li v-for="(item, index) in currentCourses" :key="index">{{ item.name }} ({{ item.students }})</li>
					</ul>
				</div>
			</div>
			<div class="col"></div>
		</div>
		<br class="clearfix">
		<div class="row mt-5">
			<div class="col">
				<h6>Dozenten / Teilnehmer</h6>
				<v-chart
					:option="optionMembers"
					@click="selectedMembers"
				/>
			</div>
			<div class="col-2">
				<div v-if="currentMembers" class="panel">
					<h5 v-if="currentMembersMode">{{ currentMembersMode }}</h5>
					<ul class="list-unstyled">
						<li v-if="currentLecturers" v-for="(name, index) in currentLecturers" :key="index">{{ name }}</li>
						<li v-if="currentStudents" v-for="(name, index) in currentStudents" :key="index">{{ name }}</li>
					</ul>
				</div>
			</div>
			<div class="col"></div>
		</div>
	</div>
</template>

<script>
import { use } from "echarts/core"
import { CanvasRenderer } from "echarts/renderers"
import { BarChart, LineChart } from "echarts/charts"
import {DataZoomInsideComponent, DataZoomSliderComponent} from "echarts/components"
import {
//	TitleComponent,
	TooltipComponent,
	LegendComponent,
	ToolboxComponent,
	GridComponent
} from "echarts/components"
import VChart, { THEME_KEY } from "vue-echarts"
import { shallowRef } from "vue"

use([
	CanvasRenderer,
	BarChart,
	LineChart,
//	TitleComponent,
	TooltipComponent,
	LegendComponent,
	ToolboxComponent,
	GridComponent,
	DataZoomSliderComponent,
	DataZoomInsideComponent,
])
export default {
	name: "Statistic",
	components: { VChart },
	props: ['courseDates','first', 'last'],
	provide: {
		[THEME_KEY]: "dark",
	},
	data() {
		return {
			chartEinnahmenAusgaben: shallowRef([]),
			data: JSON.parse(this.courseDates),
			emphasisStyle: {
				itemStyle: {
					shadowBlur: 10,
					shadowColor: 'rgba(0,0,0,0.3)'
				}
			},
			currentFinance: null,
			currentMembers: null,
			currentMembersMode: null,
			currentCourses: null,
			currentLecturers: null,
			currentStudents: null,
			option: {
				width: "100%",
				height: "500px",
				toolbox: {
					feature: {
						magicType: {
							type: ['stack']
						},
						dataView: {}
					}
				},
				tooltip: {
					trigger: 'axis'
				},
				dataZoom: [
					{
						id: 'dataZoomX1',
						type: "inside",
						disable: false,
//						xAxisIndex: [0],
						filterMode: 'filter',
						start: 50,
					},
					{
						id: 'dataZoomX2',
						type: "slider",
						disable: false,
//						xAxisIndex: [0],
						filterMode: 'filter',
						start: 50,
					},
				],
				grid: {
					top: 50,
					left: '3%',
					right: '3%',
					bottom: 50,
					containLabel: true
				},
				yAxis: {type: 'value'},
			},
			optionEinnahmenAusgaben: {
				legend: {
					data: null,
				},
				xAxis: {
					type: 'category',
					data: null,
				},
				series: null,
			},
			optionMembers: {
				legend: {
					data: null,
				},
				xAxis: {
					type: 'category',
					data: null,
				},
				series: null,
			}
		}
	},
	computed: {
		dates() {
			return Object.values(this.data);
		},
		keys() {
			return Object.keys(this.data);
		},
	},
	created() {
		this.setData();
	},
	mounted() {
		console.info('data', this.dates)
	},
	methods: {
		selectedFinance(e) {
			this.currentFinance = this.dates[e.dataIndex];
			this.currentCourses = this.currentFinance.courses.map(c => {
				return {
					name: c.pivot.name ?? c.shortname,
					students: c.contract_students.length,
				}
			}).filter(c => c.students > 0);
		},
		selectedMembers(e) {

			this.currentMembersMode = 0 == e.seriesIndex ? 'Teilnehmer' : 'Dozenten';
			this.currentMembers = this.dates[e.dataIndex];

			switch (e.seriesIndex) {
				case 0:
					this.currentMembersMode = 'Teilnehmer';
					this.currentLecturers = null;
					this.currentStudents = this.currentMembers.students;
					break;
				case 1:
					this.currentMembersMode = 'Dozenten';
					this.currentLecturers = this.currentMembers.lecturers;
					this.currentStudents = null;
					break;
				default:
					this.currentMembersMode = null;
					this.currentLecturers = null;
					this.currentStudents = null;
			}

			console.info('currentStudents', this.currentMembers)
		},
		setData() {
			if (this.dates) {
				let einnahmen = [], ausgabenByContracts = [], ausgabenByClassbooks = [], teilnehmer = [], dozenten = [],countTeilnehmer = [], countDozenten = [], netto = [];

				this.optionEinnahmenAusgaben.legend.data = ['Einnahmen','Ausgaben (Verträge)','Ausgaben (Klassenbuch)','Netto'];
				this.optionMembers.legend.data = ['Dozenten','Teilnehmer'];
				this.optionEinnahmenAusgaben.xAxis.data = this.keys.map(d => moment(d).format('DD.MM.YY'));
				this.optionMembers.xAxis.data = this.optionEinnahmenAusgaben.xAxis.data;

				$.each(this.dates,(k,v) => {
					netto.push(parseInt(v.einnahmen - v.ausgabenByContracts))
					einnahmen.push(parseInt(v.einnahmen));
					ausgabenByContracts.push(parseInt(v.ausgabenByContracts));
					ausgabenByClassbooks.push(parseInt(v.ausgabenByClassbooks));
					teilnehmer.push(v.students)
					dozenten.push(v.lecturers)
					countTeilnehmer.push(v.students.length)
					countDozenten.push(v.lecturers.length)
				});

				this.optionEinnahmenAusgaben.series = [
					{
						type: 'bar',
						stack: 'total',
						large: true,
						name: 'Einnahmen',
						legendHoverLink: true,
						data: einnahmen,
						itemStyle: {color: '#ffaa00'},
						emphasis: this.emphasisStyle,
					},
					{
						type: 'bar',
						stack: 'total',
						large: true,
						name: 'Ausgaben (Verträge)',
						legendHoverLink: true,
						data: ausgabenByContracts,
						itemStyle: {color: '#ff0000'},
						emphasis: this.emphasisStyle,
					},
					{
						type: 'bar',
						stack: 'total',
						large: true,
						name: 'Ausgaben (Klassenbuch)',
						legendHoverLink: true,
						data: ausgabenByClassbooks,
						itemStyle: {color: '#cc0000'},
						emphasis: this.emphasisStyle,
					},
					{
						type: 'bar',
						stack: 'total',
						large: true,
						name: 'Netto',
						legendHoverLink: true,
						data: netto,
						itemStyle: {color: '#009900'},
						emphasis: this.emphasisStyle,
					},
				];

				this.optionMembers.series = [
					{
						type: 'bar',
						large: true,
						name: 'Teilnehmer',
						legendHoverLink: true,
						data: countTeilnehmer,
						itemStyle: {color: '#000099'}
					},
					{
						type: 'bar',
						large: true,
						name: 'Dozenten',
						legendHoverLink: true,
						data: countDozenten,
						itemStyle: {color: '#ffaa00'}
					},
				];
				this.optionEinnahmenAusgaben = $.extend(this.optionEinnahmenAusgaben, this.option);
				this.optionMembers = $.extend(this.optionMembers, this.option);
			}
		}
	}
}
</script>

<style scoped lang="scss">
/*
.chart {
	display: block;
	clear: both;
	width: 100%;
	height: 400px;
	border: 1px solid #0a6aa1;
	margin-bottom: 20px;
	z-index: 1000;
}
*/
.row {
	height: 500px;
	min-height: 500px;
}
.col {
	min-width: 50%;
	height: 100%;
}
.panel {
	height: 400px;
	border: 1px solid #ccc;
	padding: 1.0rem;
	overflow-y: auto;
}
</style>