package ec.etudejaponaise.models;

import javax.persistence.Entity;
import javax.persistence.GeneratedValue;

import org.springframework.data.annotation.Id;

import lombok.AllArgsConstructor;
import lombok.Data;
import lombok.NoArgsConstructor;

@Data
@NoArgsConstructor
@AllArgsConstructor
@Entity
public class Stage {

	@Id @GeneratedValue private Long id;
	private String title;
	private String subtitle;
	private String address; 
	private String description;
	private String speaker;
	private String terms;
	private String picture;
	private String pictureName;
}
