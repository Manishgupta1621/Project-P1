<?php

/* feed.xml.twig */
class __TwigTemplate_9d2d72eaa4623146b3275a79f2a83e815762e9eb13d81faa7b6edda10923a093 extends Twig_Template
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
        echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>
<feed xmlns=\"http://www.w3.org/2005/Atom\" xml:lang=\"";
        // line 2
        echo (isset($context["FEED_LANG"]) ? $context["FEED_LANG"] : null);
        echo "\">
\t<link rel=\"self\" type=\"application/atom+xml\" href=\"";
        // line 3
        echo (isset($context["SELF_LINK"]) ? $context["SELF_LINK"] : null);
        echo "\" />";
        // line 5
        if ( !twig_test_empty((isset($context["FEED_TITLE"]) ? $context["FEED_TITLE"] : null))) {
            echo "<title>";
            echo (isset($context["FEED_TITLE"]) ? $context["FEED_TITLE"] : null);
            echo "</title>";
        }
        // line 7
        if ( !twig_test_empty((isset($context["FEED_SUBTITLE"]) ? $context["FEED_SUBTITLE"] : null))) {
            echo "<subtitle>";
            echo (isset($context["FEED_SUBTITLE"]) ? $context["FEED_SUBTITLE"] : null);
            echo "</subtitle>";
        }
        // line 9
        if ( !twig_test_empty((isset($context["FEED_LINK"]) ? $context["FEED_LINK"] : null))) {
            echo "<link href=\"";
            echo (isset($context["FEED_LINK"]) ? $context["FEED_LINK"] : null);
            echo "\" />";
        }
        // line 10
        echo "
\t<updated>";
        // line 11
        echo (isset($context["FEED_UPDATED"]) ? $context["FEED_UPDATED"] : null);
        echo "</updated>

\t<author><name><![CDATA[";
        // line 13
        echo (isset($context["FEED_AUTHOR"]) ? $context["FEED_AUTHOR"] : null);
        echo "]]></name></author>
\t<id>";
        // line 14
        echo (isset($context["SELF_LINK"]) ? $context["SELF_LINK"] : null);
        echo "</id>";
        // line 16
        $context['_parent'] = $context;
        $context['_seq'] = twig_ensure_traversable((isset($context["FEED_ROWS"]) ? $context["FEED_ROWS"] : null));
        foreach ($context['_seq'] as $context["_key"] => $context["row"]) {
            // line 17
            echo "\t<entry>";
            // line 18
            if ( !twig_test_empty($this->getAttribute($context["row"], "author", array()))) {
                echo "<author><name><![CDATA[";
                echo $this->getAttribute($context["row"], "author", array());
                echo "]]></name></author>";
            }
            // line 19
            echo "
\t\t<updated>";
            // line 20
            if ( !twig_test_empty($this->getAttribute($context["row"], "updated", array()))) {
                echo $this->getAttribute($context["row"], "updated", array());
            } else {
                echo $this->getAttribute($context["row"], "published", array());
            }
            echo "</updated>";
            // line 22
            if ( !twig_test_empty($this->getAttribute($context["row"], "published", array()))) {
                echo "<published>";
                echo $this->getAttribute($context["row"], "published", array());
                echo "</published>";
            }
            // line 23
            echo "
\t\t<id>";
            // line 24
            echo $this->getAttribute($context["row"], "link", array());
            echo "</id>
\t\t<link href=\"";
            // line 25
            echo $this->getAttribute($context["row"], "link", array());
            echo "\"/>
\t\t<title type=\"html\"><![CDATA[";
            // line 26
            echo $this->getAttribute($context["row"], "title", array());
            echo "]]></title>";
            // line 28
            if ((( !twig_test_empty($this->getAttribute($context["row"], "category", array())) && $this->getAttribute($context["row"], "category_name", array(), "any", true, true)) && ($this->getAttribute($context["row"], "category_name", array()) != ""))) {
                // line 29
                echo "\t\t\t<category term=\"";
                echo $this->getAttribute($context["row"], "category_name", array());
                echo "\" scheme=\"";
                echo $this->getAttribute($context["row"], "category", array());
                echo "\" label=\"";
                echo $this->getAttribute($context["row"], "category_name", array());
                echo "\"/>";
            }
            // line 31
            echo "
\t\t<content type=\"html\" xml:base=\"";
            // line 32
            echo $this->getAttribute($context["row"], "link", array());
            echo "\"><![CDATA[";
            // line 33
            echo $this->getAttribute($context["row"], "description", array());
            if ( !twig_test_empty($this->getAttribute($context["row"], "statistics", array()))) {
                echo "<p>";
                echo $this->env->getExtension('phpbb')->lang("STATISTICS");
                echo ":";
                echo $this->getAttribute($context["row"], "statistics", array());
                echo "</p>";
            }
            echo "<hr />
]]></content>
\t</entry>";
        }
        $_parent = $context['_parent'];
        unset($context['_seq'], $context['_iterated'], $context['_key'], $context['row'], $context['_parent'], $context['loop']);
        $context = array_intersect_key($context, $_parent) + $_parent;
        // line 37
        echo "</feed>
";
    }

    public function getTemplateName()
    {
        return "feed.xml.twig";
    }

    public function isTraitable()
    {
        return false;
    }

    public function getDebugInfo()
    {
        return array (  137 => 37,  121 => 33,  118 => 32,  115 => 31,  106 => 29,  104 => 28,  101 => 26,  97 => 25,  93 => 24,  90 => 23,  84 => 22,  77 => 20,  74 => 19,  68 => 18,  66 => 17,  62 => 16,  59 => 14,  55 => 13,  50 => 11,  47 => 10,  41 => 9,  35 => 7,  29 => 5,  26 => 3,  22 => 2,  19 => 1,);
    }
}
/* <?xml version="1.0" encoding="UTF-8"?>*/
/* <feed xmlns="http://www.w3.org/2005/Atom" xml:lang="{{ FEED_LANG }}">*/
/* 	<link rel="self" type="application/atom+xml" href="{{ SELF_LINK }}" />*/
/* */
/* 	{% if not FEED_TITLE is empty %}<title>{{ FEED_TITLE }}</title>{% endif %}*/
/* */
/* 	{% if not FEED_SUBTITLE is empty %}<subtitle>{{ FEED_SUBTITLE }}</subtitle>{% endif %}*/
/* */
/* 	{% if not FEED_LINK is empty %}<link href="{{ FEED_LINK }}" />{% endif %}*/
/* */
/* 	<updated>{{ FEED_UPDATED }}</updated>*/
/* */
/* 	<author><name><![CDATA[{{ FEED_AUTHOR }}]]></name></author>*/
/* 	<id>{{ SELF_LINK }}</id>*/
/* */
/* 	{% for row in FEED_ROWS %}*/
/* 	<entry>*/
/* 		{% if not row.author is empty %}<author><name><![CDATA[{{ row.author }}]]></name></author>{% endif %}*/
/* */
/* 		<updated>{% if not row.updated is empty %}{{ row.updated }} {% else %}{{ row.published }}{% endif %}</updated>*/
/* */
/* 		{% if not row.published is empty %}<published>{{ row.published }}</published>{% endif %}*/
/* */
/* 		<id>{{ row.link }}</id>*/
/* 		<link href="{{ row.link }}"/>*/
/* 		<title type="html"><![CDATA[{{ row.title }}]]></title>*/
/* */
/* 		{% if not row.category is empty and row.category_name is defined and row.category_name != '' %}*/
/* 			<category term="{{ row.category_name }}" scheme="{{ row.category }}" label="{{ row.category_name }}"/>*/
/* 		{% endif %}*/
/* */
/* 		<content type="html" xml:base="{{ row.link }}"><![CDATA[*/
/* {{ row.description }}{% if not row.statistics is empty %}<p>{{ lang('STATISTICS') }}: {{ row.statistics }}</p>{% endif %}<hr />*/
/* ]]></content>*/
/* 	</entry>*/
/* 	{% endfor %}*/
/* </feed>*/
/* */
