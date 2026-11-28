<?php /* Template Name: Segment Tool */ ?>
<?php get_header(); ?>

<style>
	

	.question {
	    margin-bottom: 20px;
	    background-color: rgba(255, 255, 255, .5);
	    padding: 15px 20px;
	}

	input[type="radio"] {
    	margin: 5px !important;
	}

	h3 {
	    margin-bottom: 30px;
	}

	table {
	    border-collapse: collapse;
	    width: 100%;
	}

	table th,
	table td {
	    border: 1px solid black;
	    padding: 8px;
	    text-align: left;
	}

	table th {
	    background-color: #f2f2f2;
	}

	label {
	    margin-right: 20px;
	}

	.question {
	    margin-bottom: 10px;
	    background-color: rgba(255, 255, 255, .5);
	    padding: 15px 20px;
	}

	button#calculateBtn {
	    border-radius: 0;
	    border: 0;
	}

	table#resultsTable {
/*	    display: none;*/
	}

	.error-message {
	    padding:10px 0;
	    display:inline-block;
	}

	div#result {
	    margin: 30px 0;
	    font-weight: bold;
	}
</style>

<div class="fl-content-full container">
	<div class="row">
		<div class="fl-content">
			<h1 class="fl-heading" style="margin-top:0;">
				<span class="fl-heading-text"><?php the_title(); ?></span>
			</h1>
			<h3>Please indicate how strongly you agree or disagree with each of the following statements. (Scale from 1=Strongly disagree to 7=Strongly agree)</h3>
		    <form id="calculatorForm">
		        <!-- The questions will be added here -->
		    </form>
		    <!-- Move the Calculate button to after the form -->
		    <button id="calculateBtn">Submit</button>
		    <div id="result"></div>
		    <table id="resultsTable"></table>
		    <script src="/wp-content/themes/bb-theme-child/segment-tool/scripts.js"></script>
		</div>
	</div>
</div>

<?php get_footer(); ?>