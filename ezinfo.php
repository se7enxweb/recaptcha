<?php
/**
 * reCAPTCHA extension for Exponential
 * Written by Bruce Morrison <bruce@stuffandcontent.com>
 * Copyright (C) 2008. Bruce Morrison.  All rights reserved.
 * http://www.stuffandcontent.com
 *
 * This program is free software; you can redistribute it and/or
 * modify it under the terms of the GNU General Public License
 * as published by the Free Software Foundation; version 2 of the License.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program; if not, write to the Free Software
 * Foundation, Inc., 59 Temple Place - Suite 330, Boston, MA 02111-1307, USA.
 */

class recaptchaInfo
{
    static function info()
    {
        return array(
            'Name' => "reCAPTCHA Exponential Integration",
            'Version' => "1.4.18",
            'Official status' => "Supported",
            'Author' => "<a href='http://www.stuffandcontent.com'>Bruce Morrison</a>",
            'Maintainer' => "<a href='https://se7enx.com'>7x</a>",
            'Copyright' => "Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved. Copyright (C) 2008 - 2011 Bruce Morrison",
            'License' => "GNU General Public License v2.0 (or any later version)",
            'Info_url' => "https://github.com/se7enxweb/recaptcha",
            'Includes the following third-party software' => array( 'Name' => 'PHP Library for reCAPTCHA',
                                                                    'Version' => '1.4.12',
                                                                    'License' => 'GPL - Mike Crawford &  Ben Maurer 2007',
                                                                    'For more information' => 'https://github.com/google/recaptcha' )
        );
    }
}
