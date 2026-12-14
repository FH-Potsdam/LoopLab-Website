<?php

function get_link_target(string $url, string $site_url): string
{
	if (str_contains($url, $site_url)) {
		return "_self";
	}
	return "_blank";
}
