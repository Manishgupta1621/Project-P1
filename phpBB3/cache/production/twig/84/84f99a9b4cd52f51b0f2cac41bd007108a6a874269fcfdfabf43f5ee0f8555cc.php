<?php

/* index_body.html */
class __TwigTemplate_6ba0a1ad2ca3dea5891da82b60385c53e9b78c8641e0e02a0d6681a6698592be extends Twig_Template
{
    public function __construct(Twig_Environment $env)
    {
        parent::__construct($env);

        $this->parent = false;

        $this->blocks = array(
        );
    }

    protected function doDisplay(array $context, array $blocks = array())
    {
        // line 1
        $location = "overall_header.html";
        $namespace = false;
        if (strpos($location, '@') === 0) {
            $namespace = substr($location, 1, strpos($location, '/') - 1);
            $previous_look_up_order = $this->env->getNamespaceLookUpOrder();
            $this->env->setNamespaceLookUpOrder(array($namespace, '__main__'));
        }
        $this->loadTemplate("overall_header.html", "index_body.html", 1)->display($context);
        if ($namespace) {
            $this->env->setNamespaceLookUpOrder($previous_look_up_order);
        }
        // line 2
        echo "
";
        // line 3
        // line 4
        echo "
";
        // line 5
        // line 6
        echo "
";
        // line 7
        $location = "forumlist_body.html";
        $namespace = false;
        if (strpos($location, '@') === 0) {
            $namespace = substr($location, 1, strpos($location, '/') - 1);
            $previous_look_up_order = $this->env->getNamespaceLookUpOrder();
            $this->env->setNamespaceLookUpOrder(array($namespace, '__main__'));
        }
        $this->loadTemplate("forumlist_body.html", "index_body.html", 7)->display($context);
        if ($namespace) {
            $this->env->setNamespaceLookUpOrder($previous_look_up_order);
        }
        // line 8
        echo "

<div class=\"action-bar compact\">
    ";
        // line 11
        if ((isset($context["U_MARK_FORUMS"]) ? $context["U_MARK_FORUMS"] : null)) {
            // line 12
            echo "\t\t<a href=\"";
            echo (isset($context["U_MARK_FORUMS"]) ? $context["U_MARK_FORUMS"] : null);
            echo "\" class=\"mark-read\" accesskey=\"m\" data-ajax=\"mark_forums_read\">";
            echo $this->env->getExtension('phpbb')->lang("MARK_FORUMS_READ");
            echo "</a>
        ";
            // line 13
            if ((isset($context["S_USER_LOGGED_IN"]) ? $context["S_USER_LOGGED_IN"] : null)) {
                echo "<br /><br />";
                echo (isset($context["CURRENT_TIME"]) ? $context["CURRENT_TIME"] : null);
            }
            // line 14
            echo "        <br />";
            echo (isset($context["S_TIMEZONE"]) ? $context["S_TIMEZONE"] : null);
            echo "
    ";
        }
        // line 16
        echo "</div>


";
        // line 19
        // line 20
        echo "
";
        // line 21
        // line 22
        echo "
<div class=\"forabg index-footer\">
    <div class=\"inner\">
        <ul class=\"topiclist\">
            <li class=\"header\">
                <dl class=\"row-item\">
                    <dt><div class=\"list-inner\">";
        // line 28
        echo $this->env->getExtension('phpbb')->lang("INFORMATION");
        echo "</dt>
                </dl>
            </li>
        </ul>
        <ul class=\"topiclist forums\">
        \t";
        // line 33
        if (( !(isset($context["S_USER_LOGGED_IN"]) ? $context["S_USER_LOGGED_IN"] : null) &&  !(isset($context["S_IS_BOT"]) ? $context["S_IS_BOT"] : null))) {
            // line 34
            echo "        \t
            ";
        }
        // line 36
        echo "            ";
        if ((isset($context["S_DISPLAY_ONLINE_LIST"]) ? $context["S_DISPLAY_ONLINE_LIST"] : null)) {
            // line 37
            echo "            <li class=\"row\">
                <div class=\"stat-block online-list\">
                    ";
            // line 39
            if ((isset($context["U_VIEWONLINE"]) ? $context["U_VIEWONLINE"] : null)) {
                echo "<h3><i class=\"fa fa-tachometer\"></i> <a href=\"";
                echo (isset($context["U_VIEWONLINE"]) ? $context["U_VIEWONLINE"] : null);
                echo "\">";
                echo $this->env->getExtension('phpbb')->lang("WHO_IS_ONLINE");
                echo "</a></h3>";
            } else {
                echo "<h3><i class=\"fa fa-tachometer\"></i> ";
                echo $this->env->getExtension('phpbb')->lang("WHO_IS_ONLINE");
                echo "</h3>";
            }
            // line 40
            echo "                    <p>
                        ";
            // line 41
            // line 42
            echo "                        ";
            echo (isset($context["TOTAL_USERS_ONLINE"]) ? $context["TOTAL_USERS_ONLINE"] : null);
            echo " (";
            echo $this->env->getExtension('phpbb')->lang("ONLINE_EXPLAIN");
            echo ")<br />";
            echo (isset($context["RECORD_USERS"]) ? $context["RECORD_USERS"] : null);
            echo "<br /> <br />";
            echo (isset($context["LOGGED_IN_USER_LIST"]) ? $context["LOGGED_IN_USER_LIST"] : null);
            echo "
                        ";
            // line 43
            if ((isset($context["LEGEND"]) ? $context["LEGEND"] : null)) {
                echo "<br /><strong>";
                echo $this->env->getExtension('phpbb')->lang("LEGEND");
                echo $this->env->getExtension('phpbb')->lang("COLON");
                echo " ";
                echo (isset($context["LEGEND"]) ? $context["LEGEND"] : null);
                echo "</strong>";
            }
            // line 44
            echo "                        ";
            // line 45
            echo "                    </p>
                </div>
            </li>
            ";
        }
        // line 49
        echo "            ";
        if (((isset($context["S_DISPLAY_BIRTHDAY_LIST"]) ? $context["S_DISPLAY_BIRTHDAY_LIST"] : null) && twig_length_filter($this->env, $this->getAttribute((isset($context["loops"]) ? $context["loops"] : null), "birthdays", array())))) {
            // line 50
            echo "            <li class=\"row\">
                <div class=\"stat-block birthday-list\">
                    <h3><i class=\"fa fa-birthday-cake\"></i> ";
            // line 52
            echo $this->env->getExtension('phpbb')->lang("BIRTHDAYS");
            echo "</h3>
                    <p>
                        ";
            // line 54
            // line 55
            echo "                        ";
            if (twig_length_filter($this->env, $this->getAttribute((isset($context["loops"]) ? $context["loops"] : null), "birthdays", array()))) {
                echo $this->env->getExtension('phpbb')->lang("CONGRATULATIONS");
                echo $this->env->getExtension('phpbb')->lang("COLON");
                echo " <strong>";
                $context['_parent'] = $context;
                $context['_seq'] = twig_ensure_traversable($this->getAttribute((isset($context["loops"]) ? $context["loops"] : null), "birthdays", array()));
                foreach ($context['_seq'] as $context["_key"] => $context["birthdays"]) {
                    echo $this->getAttribute($context["birthdays"], "USERNAME", array());
                    if (($this->getAttribute($context["birthdays"], "AGE", array()) !== "")) {
                        echo " (";
                        echo $this->getAttribute($context["birthdays"], "AGE", array());
                        echo ")";
                    }
                    if ( !$this->getAttribute($context["birthdays"], "S_LAST_ROW", array())) {
                        echo ", ";
                    }
                }
                $_parent = $context['_parent'];
                unset($context['_seq'], $context['_iterated'], $context['_key'], $context['birthdays'], $context['_parent'], $context['loop']);
                $context = array_intersect_key($context, $_parent) + $_parent;
                echo "</strong>";
            } else {
                echo $this->env->getExtension('phpbb')->lang("NO_BIRTHDAYS");
            }
            // line 56
            echo "                        ";
            // line 57
            echo "                    </p>
                </div>
            </li>
            ";
        }
        // line 60
        echo "    
            ";
        // line 61
        if ((isset($context["NEWEST_USER"]) ? $context["NEWEST_USER"] : null)) {
            // line 62
            echo "\t\t\t<li class=\"row\">
                <div class=\"stat-block statistics\">
                    <h3><i class=\"fa fa-line-chart\"></i> ";
            // line 64
            echo $this->env->getExtension('phpbb')->lang("STATISTICS");
            echo "</h3>
                    <p>
                        ";
            // line 66
            // line 67
            echo "                        ";
            echo (isset($context["TOTAL_POSTS"]) ? $context["TOTAL_POSTS"] : null);
            echo " &bull; ";
            echo (isset($context["TOTAL_TOPICS"]) ? $context["TOTAL_TOPICS"] : null);
            echo " &bull; ";
            echo (isset($context["TOTAL_USERS"]) ? $context["TOTAL_USERS"] : null);
            echo " &bull; ";
            echo (isset($context["NEWEST_USER"]) ? $context["NEWEST_USER"] : null);
            echo "
                        ";
            // line 68
            // line 69
            echo "                    </p>
                </div>
            </li>
            ";
        }
        // line 72
        echo "                
        </ul>
    </div>
</div>










";
        // line 86
        // line 87
        echo "
";
        // line 88
        $location = "overall_footer.html";
        $namespace = false;
        if (strpos($location, '@') === 0) {
            $namespace = substr($location, 1, strpos($location, '/') - 1);
            $previous_look_up_order = $this->env->getNamespaceLookUpOrder();
            $this->env->setNamespaceLookUpOrder(array($namespace, '__main__'));
        }
        $this->loadTemplate("overall_footer.html", "index_body.html", 88)->display($context);
        if ($namespace) {
            $this->env->setNamespaceLookUpOrder($previous_look_up_order);
        }
    }

    public function getTemplateName()
    {
        return "index_body.html";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  262 => 88,  259 => 87,  258 => 86,  242 => 72,  236 => 69,  235 => 68,  224 => 67,  223 => 66,  218 => 64,  214 => 62,  212 => 61,  209 => 60,  203 => 57,  201 => 56,  175 => 55,  174 => 54,  169 => 52,  165 => 50,  162 => 49,  156 => 45,  154 => 44,  145 => 43,  134 => 42,  133 => 41,  130 => 40,  118 => 39,  114 => 37,  111 => 36,  107 => 34,  105 => 33,  97 => 28,  89 => 22,  88 => 21,  85 => 20,  84 => 19,  79 => 16,  73 => 14,  68 => 13,  61 => 12,  59 => 11,  54 => 8,  42 => 7,  39 => 6,  38 => 5,  35 => 4,  34 => 3,  31 => 2,  19 => 1,);
    }
}
/* <!-- INCLUDE overall_header.html -->*/
/* */
/* <!-- EVENT index_body_markforums_before -->*/
/* */
/* <!-- EVENT index_body_markforums_after -->*/
/* */
/* <!-- INCLUDE forumlist_body.html -->*/
/* */
/* */
/* <div class="action-bar compact">*/
/*     <!-- IF U_MARK_FORUMS -->*/
/* 		<a href="{U_MARK_FORUMS}" class="mark-read" accesskey="m" data-ajax="mark_forums_read">{L_MARK_FORUMS_READ}</a>*/
/*         <!-- IF S_USER_LOGGED_IN --><br /><br />{CURRENT_TIME}<!-- ENDIF -->*/
/*         <br />{S_TIMEZONE}*/
/*     <!-- ENDIF -->*/
/* </div>*/
/* */
/* */
/* <!-- EVENT index_body_forumlist_body_after -->*/
/* */
/* <!-- EVENT index_body_stat_blocks_before -->*/
/* */
/* <div class="forabg index-footer">*/
/*     <div class="inner">*/
/*         <ul class="topiclist">*/
/*             <li class="header">*/
/*                 <dl class="row-item">*/
/*                     <dt><div class="list-inner">{L_INFORMATION}</dt>*/
/*                 </dl>*/
/*             </li>*/
/*         </ul>*/
/*         <ul class="topiclist forums">*/
/*         	<!-- IF not S_USER_LOGGED_IN and not S_IS_BOT -->*/
/*         	*/
/*             <!-- ENDIF -->*/
/*             <!-- IF S_DISPLAY_ONLINE_LIST -->*/
/*             <li class="row">*/
/*                 <div class="stat-block online-list">*/
/*                     <!-- IF U_VIEWONLINE --><h3><i class="fa fa-tachometer"></i> <a href="{U_VIEWONLINE}">{L_WHO_IS_ONLINE}</a></h3><!-- ELSE --><h3><i class="fa fa-tachometer"></i> {L_WHO_IS_ONLINE}</h3><!-- ENDIF -->*/
/*                     <p>*/
/*                         <!-- EVENT index_body_block_online_prepend -->*/
/*                         {TOTAL_USERS_ONLINE} ({L_ONLINE_EXPLAIN})<br />{RECORD_USERS}<br /> <br />{LOGGED_IN_USER_LIST}*/
/*                         <!-- IF LEGEND --><br /><strong>{L_LEGEND}{L_COLON} {LEGEND}</strong><!-- ENDIF -->*/
/*                         <!-- EVENT index_body_block_online_append -->*/
/*                     </p>*/
/*                 </div>*/
/*             </li>*/
/*             <!-- ENDIF -->*/
/*             <!-- IF S_DISPLAY_BIRTHDAY_LIST and .birthdays -->*/
/*             <li class="row">*/
/*                 <div class="stat-block birthday-list">*/
/*                     <h3><i class="fa fa-birthday-cake"></i> {L_BIRTHDAYS}</h3>*/
/*                     <p>*/
/*                         <!-- EVENT index_body_block_birthday_prepend -->*/
/*                         <!-- IF .birthdays -->{L_CONGRATULATIONS}{L_COLON} <strong><!-- BEGIN birthdays -->{birthdays.USERNAME}<!-- IF birthdays.AGE !== '' --> ({birthdays.AGE})<!-- ENDIF --><!-- IF not birthdays.S_LAST_ROW -->, <!-- ENDIF --><!-- END birthdays --></strong><!-- ELSE -->{L_NO_BIRTHDAYS}<!-- ENDIF -->*/
/*                         <!-- EVENT index_body_block_birthday_append -->*/
/*                     </p>*/
/*                 </div>*/
/*             </li>*/
/*             <!-- ENDIF -->    */
/*             <!-- IF NEWEST_USER -->*/
/* 			<li class="row">*/
/*                 <div class="stat-block statistics">*/
/*                     <h3><i class="fa fa-line-chart"></i> {L_STATISTICS}</h3>*/
/*                     <p>*/
/*                         <!-- EVENT index_body_block_stats_prepend -->*/
/*                         {TOTAL_POSTS} &bull; {TOTAL_TOPICS} &bull; {TOTAL_USERS} &bull; {NEWEST_USER}*/
/*                         <!-- EVENT index_body_block_stats_append -->*/
/*                     </p>*/
/*                 </div>*/
/*             </li>*/
/*             <!-- ENDIF -->                */
/*         </ul>*/
/*     </div>*/
/* </div>*/
/* */
/* */
/* */
/* */
/* */
/* */
/* */
/* */
/* */
/* */
/* <!-- EVENT index_body_stat_blocks_after -->*/
/* */
/* <!-- INCLUDE overall_footer.html -->*/
/* */
