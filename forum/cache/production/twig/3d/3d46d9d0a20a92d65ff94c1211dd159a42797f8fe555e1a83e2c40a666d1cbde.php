<?php

/* index_body.html */
class __TwigTemplate_34a0b646a471c21485ee0a2258c35bb1183e391e400b82fa51a0102d4091d8f9 extends Twig_Template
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
        // line 3
        // line 5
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

<div class=\"action-bar compact\">";
        // line 11
        if ((isset($context["U_MARK_FORUMS"]) ? $context["U_MARK_FORUMS"] : null)) {
            // line 12
            echo "\t\t<a href=\"";
            echo (isset($context["U_MARK_FORUMS"]) ? $context["U_MARK_FORUMS"] : null);
            echo "\" class=\"mark-read\" accesskey=\"m\" data-ajax=\"mark_forums_read\">";
            echo $this->env->getExtension('phpbb')->lang("MARK_FORUMS_READ");
            echo "</a>";
            // line 13
            if ((isset($context["S_USER_LOGGED_IN"]) ? $context["S_USER_LOGGED_IN"] : null)) {
                echo "<br /><br />";
                echo (isset($context["CURRENT_TIME"]) ? $context["CURRENT_TIME"] : null);
            }
            // line 14
            echo "        <br />";
            echo (isset($context["S_TIMEZONE"]) ? $context["S_TIMEZONE"] : null);
        }
        // line 16
        echo "</div>";
        // line 19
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
        <ul class=\"topiclist forums\">";
        // line 33
        if (( !(isset($context["S_USER_LOGGED_IN"]) ? $context["S_USER_LOGGED_IN"] : null) &&  !(isset($context["S_IS_BOT"]) ? $context["S_IS_BOT"] : null))) {
        }
        // line 36
        if ((isset($context["S_DISPLAY_ONLINE_LIST"]) ? $context["S_DISPLAY_ONLINE_LIST"] : null)) {
            // line 37
            echo "            <li class=\"row\">
                <div class=\"stat-block online-list\">";
            // line 39
            if ((isset($context["U_VIEWONLINE"]) ? $context["U_VIEWONLINE"] : null)) {
                echo "<h3><i class=\"fa fa-tachometer\"></i> <a href=\"";
                echo (isset($context["U_VIEWONLINE"]) ? $context["U_VIEWONLINE"] : null);
                echo "\">";
                echo $this->env->getExtension('phpbb')->lang("WHO_IS_ONLINE");
                echo "</a></h3>";
            } else {
                echo "<h3><i class=\"fa fa-tachometer\"></i>";
                echo $this->env->getExtension('phpbb')->lang("WHO_IS_ONLINE");
                echo "</h3>";
            }
            // line 40
            echo "                    <p>";
            // line 41
            // line 42
            echo (isset($context["TOTAL_USERS_ONLINE"]) ? $context["TOTAL_USERS_ONLINE"] : null);
            echo " (";
            echo $this->env->getExtension('phpbb')->lang("ONLINE_EXPLAIN");
            echo ")<br />";
            echo (isset($context["RECORD_USERS"]) ? $context["RECORD_USERS"] : null);
            echo "<br /> <br />";
            echo (isset($context["LOGGED_IN_USER_LIST"]) ? $context["LOGGED_IN_USER_LIST"] : null);
            // line 43
            if ((isset($context["LEGEND"]) ? $context["LEGEND"] : null)) {
                echo "<br /><strong>";
                echo $this->env->getExtension('phpbb')->lang("LEGEND");
                echo $this->env->getExtension('phpbb')->lang("COLON");
                echo (isset($context["LEGEND"]) ? $context["LEGEND"] : null);
                echo "</strong>";
            }
            // line 44
            // line 45
            echo "                    </p>
                </div>
            </li>";
        }
        // line 49
        if (((isset($context["S_DISPLAY_BIRTHDAY_LIST"]) ? $context["S_DISPLAY_BIRTHDAY_LIST"] : null) && twig_length_filter($this->env, $this->getAttribute((isset($context["loops"]) ? $context["loops"] : null), "birthdays", array())))) {
            // line 50
            echo "            <li class=\"row\">
                <div class=\"stat-block birthday-list\">
                    <h3><i class=\"fa fa-birthday-cake\"></i>";
            // line 52
            echo $this->env->getExtension('phpbb')->lang("BIRTHDAYS");
            echo "</h3>
                    <p>";
            // line 54
            // line 55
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
                        echo ",";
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
            // line 57
            echo "                    </p>
                </div>
            </li>";
        }
        // line 61
        if ((isset($context["NEWEST_USER"]) ? $context["NEWEST_USER"] : null)) {
            // line 62
            echo "\t\t\t<li class=\"row\">
                <div class=\"stat-block statistics\">
                    <h3><i class=\"fa fa-line-chart\"></i>";
            // line 64
            echo $this->env->getExtension('phpbb')->lang("STATISTICS");
            echo "</h3>
                    <p>";
            // line 66
            // line 67
            echo (isset($context["TOTAL_POSTS"]) ? $context["TOTAL_POSTS"] : null);
            echo " &bull;";
            echo (isset($context["TOTAL_TOPICS"]) ? $context["TOTAL_TOPICS"] : null);
            echo " &bull;";
            echo (isset($context["TOTAL_USERS"]) ? $context["TOTAL_USERS"] : null);
            echo " &bull;";
            echo (isset($context["NEWEST_USER"]) ? $context["NEWEST_USER"] : null);
            // line 68
            // line 69
            echo "                    </p>
                </div>
            </li>";
        }
        // line 72
        echo "                
        </ul>
    </div>
</div>";
        // line 86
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
        return array (  203 => 88,  202 => 86,  197 => 72,  192 => 69,  191 => 68,  183 => 67,  182 => 66,  178 => 64,  174 => 62,  172 => 61,  167 => 57,  166 => 56,  141 => 55,  140 => 54,  136 => 52,  132 => 50,  130 => 49,  125 => 45,  124 => 44,  116 => 43,  108 => 42,  107 => 41,  105 => 40,  93 => 39,  90 => 37,  88 => 36,  85 => 33,  78 => 28,  70 => 22,  69 => 21,  68 => 19,  66 => 16,  62 => 14,  57 => 13,  51 => 12,  49 => 11,  45 => 8,  33 => 7,  32 => 5,  31 => 3,  19 => 1,);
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
